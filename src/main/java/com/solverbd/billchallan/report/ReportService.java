package com.solverbd.billchallan.report;

import com.solverbd.billchallan.common.exception.NotFoundException;
import com.solverbd.billchallan.common.util.Money;
import com.solverbd.billchallan.finance.MoneyReceipt;
import com.solverbd.billchallan.finance.MoneyReceiptRepository;
import com.solverbd.billchallan.party.Party;
import com.solverbd.billchallan.party.PartyService;
import com.solverbd.billchallan.product.ProductRepository;
import com.solverbd.billchallan.product.ProductService;
import com.solverbd.billchallan.product.StockMovement;
import com.solverbd.billchallan.product.StockMovementRepository;
import com.solverbd.billchallan.report.dto.ReportDtos.PartyLedgerReport;
import com.solverbd.billchallan.report.dto.ReportDtos.PartyLedgerRow;
import com.solverbd.billchallan.report.dto.ReportDtos.PendingRow;
import com.solverbd.billchallan.report.dto.ReportDtos.ProfitReport;
import com.solverbd.billchallan.report.dto.ReportDtos.ProfitRow;
import com.solverbd.billchallan.report.dto.ReportDtos.SalesRow;
import com.solverbd.billchallan.report.dto.ReportDtos.StockReportRow;
import com.solverbd.billchallan.report.dto.ReportDtos.VatRow;
import com.solverbd.billchallan.sales.Bill;
import com.solverbd.billchallan.sales.BillRepository;
import org.springframework.data.domain.PageRequest;
import org.springframework.jdbc.core.JdbcTemplate;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;

import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.temporal.ChronoUnit;
import java.util.ArrayList;
import java.util.Comparator;
import java.util.List;
import java.util.Map;

@Service
public class ReportService {

    private final JdbcTemplate jdbc;
    private final BillRepository billRepository;
    private final MoneyReceiptRepository moneyReceiptRepository;
    private final ProductRepository productRepository;
    private final ProductService productService;
    private final StockMovementRepository stockMovementRepository;
    private final PartyService partyService;

    public ReportService(JdbcTemplate jdbc, BillRepository billRepository,
                         MoneyReceiptRepository moneyReceiptRepository, ProductRepository productRepository,
                         ProductService productService, StockMovementRepository stockMovementRepository,
                         PartyService partyService) {
        this.jdbc = jdbc;
        this.billRepository = billRepository;
        this.moneyReceiptRepository = moneyReceiptRepository;
        this.productRepository = productRepository;
        this.productService = productService;
        this.stockMovementRepository = stockMovementRepository;
        this.partyService = partyService;
    }

    @Transactional(readOnly = true)
    public List<SalesRow> sales(LocalDate from, LocalDate to, Long partyId) {
        List<Bill> bills = billRepository.findAllBetween(from, to);
        return bills.stream()
                .filter(b -> partyId == null || b.getParty().getId().equals(partyId))
                .map(b -> new SalesRow(b.getBillDate(), b.getBillNo(), b.getParty().getName(), b.getBillType(),
                        b.getStatus(), Money.scale(b.getSubtotal()), Money.scale(b.getDiscount()),
                        Money.scale(b.getVatAmount()), Money.scale(b.getAitAmount()), Money.scale(b.getTotalAmount()),
                        Money.scale(b.getPaidAmount()), Money.scale(b.getDueAmount())))
                .toList();
    }

    @Transactional(readOnly = true)
    public List<VatRow> vat(LocalDate from, LocalDate to, String vatStatus) {
        List<VatRow> rows = new ArrayList<>();
        for (Bill b : billRepository.findAllBetween(from, to)) {
            if (Money.nz(b.getVatAmount()).signum() <= 0 && Money.nz(b.getAitAmount()).signum() <= 0) {
                continue;
            }
            boolean settled = "PAID".equals(b.getStatus()) || Money.nz(b.getDueAmount()).signum() <= 0;
            String status = settled ? "1" : "0";
            if (vatStatus != null && !vatStatus.isBlank() && !status.equals(vatStatus)) {
                continue;
            }
            rows.add(new VatRow("BILL", b.getBillDate(), b.getBillNo(), b.getParty().getName(), b.getBillNo(),
                    b.getVatType(), Money.scale(b.getSubtotal().subtract(b.getDiscount())),
                    Money.scale(b.getVatAmount()), Money.scale(b.getAitAmount()), status));
        }
        return rows;
    }

    @Transactional(readOnly = true)
    public List<PendingRow> pending(Long partyId, LocalDate asOf) {
        LocalDate today = asOf == null ? LocalDate.now() : asOf;
        return billRepository.findAllPending().stream()
                .filter(b -> partyId == null || b.getParty().getId().equals(partyId))
                .map(b -> new PendingRow(b.getBillNo(), b.getBillDate(), b.getParty().getName(), b.getBillType(),
                        Money.scale(b.getTotalAmount()), Money.scale(b.getPaidAmount()), Money.scale(b.getDueAmount()),
                        Math.max(0, ChronoUnit.DAYS.between(b.getBillDate(), today))))
                .toList();
    }

    @Transactional(readOnly = true)
    public PartyLedgerReport partyLedger(Long partyId, LocalDate from, LocalDate to) {
        Party party = partyService.get(partyId);
        List<PartyLedgerRow> raw = new ArrayList<>();
        BigDecimal opening = Money.nz(party.getOpeningBalance());

        // We include transactions before `from` in the opening balance.
        for (BillLite b : jdbcBills(partyId)) {
            if (!b.date().isBefore(from)) {
                raw.add(new PartyLedgerRow(b.date(), "BILL", b.docNo(), "Bill (" + b.billType() + ")", b.total(), BigDecimal.ZERO, null));
            } else {
                opening = opening.add(b.total());
            }
        }
        for (MoneyReceipt r : moneyReceiptRepository.findAllBetween(LocalDate.of(2000, 1, 1), to)) {
            if (!r.getParty().getId().equals(partyId)) {
                continue;
            }
            if (!r.getReceiptDate().isBefore(from)) {
                raw.add(new PartyLedgerRow(r.getReceiptDate(), "RECEIPT", r.getReceiptNo(), "Money receipt (" + r.getPaymentMethod() + ")", BigDecimal.ZERO, Money.scale(r.getAmount()), null));
            } else {
                opening = opening.subtract(Money.nz(r.getAmount()));
            }
        }
        raw.sort(Comparator.comparing(PartyLedgerRow::date).thenComparing(PartyLedgerRow::entryType));
        BigDecimal running = Money.scale(opening);
        BigDecimal totalDebit = BigDecimal.ZERO;
        BigDecimal totalCredit = BigDecimal.ZERO;
        List<PartyLedgerRow> rows = new ArrayList<>();
        for (PartyLedgerRow row : raw) {
            if (!row.date().isAfter(to)) {
                running = running.add(row.debit()).subtract(row.credit());
                totalDebit = totalDebit.add(row.debit());
                totalCredit = totalCredit.add(row.credit());
                rows.add(new PartyLedgerRow(row.date(), row.entryType(), row.referenceNo(), row.description(),
                        Money.scale(row.debit()), Money.scale(row.credit()), Money.scale(running)));
            }
        }
        return new PartyLedgerReport(party.getId(), party.getName(), from, to, Money.scale(opening),
                Money.scale(totalDebit), Money.scale(totalCredit), Money.scale(running), rows);
    }

    private record BillLite(LocalDate date, String docNo, String billType, BigDecimal total) {
    }

    private List<BillLite> jdbcBills(Long partyId) {
        return jdbc.query("SELECT bill_date, bill_no, bill_type, total_amount FROM bills WHERE party_id = ? AND is_active = TRUE ORDER BY bill_date ASC, id ASC",
                (rs, i) -> new BillLite(rs.getDate("bill_date").toLocalDate(), rs.getString("bill_no"),
                        rs.getString("bill_type"), Money.nz(rs.getBigDecimal("total_amount"))),
                partyId);
    }

    @Transactional(readOnly = true)
    public List<StockReportRow> stock() {
        return productRepository.findAllByIsActiveTrueOrderByNameAsc().stream()
                .map(p -> new StockReportRow(p.getCode(), p.getName(), p.getCategory(), p.getUnit(),
                        Money.scale(p.getStockQty()), Money.scale(p.getReorderLevel()), Money.scale(p.getPurchasePrice()),
                        Money.scale(Money.nz(p.getStockQty()).multiply(Money.nz(p.getPurchasePrice()))),
                        Money.nz(p.getReorderLevel()).signum() > 0 && Money.nz(p.getStockQty()).compareTo(p.getReorderLevel()) <= 0))
                .toList();
    }

    @Transactional(readOnly = true)
    public List<StockMovement> stockMovements(LocalDate from, LocalDate to) {
        return stockMovementRepository.search(null, from, to, PageRequest.of(0, 2000)).getContent();
    }

    @Transactional(readOnly = true)
    public List<MoneyReceipt> receipts(LocalDate from, LocalDate to, Long partyId) {
        return moneyReceiptRepository.findAllBetween(from, to).stream()
                .filter(r -> partyId == null || r.getParty().getId().equals(partyId))
                .toList();
    }

    @Transactional(readOnly = true)
    public ProfitReport profit(LocalDate from, LocalDate to) {
        // Cost is taken from stock movements recorded against bills (unit cost snapshot).
        Map<String, BigDecimal> costByBill = new java.util.HashMap<>();
        List<Map<String, Object>> costRows = jdbc.queryForList(
                "SELECT reference_no, COALESCE(SUM(ABS(quantity) * unit_cost), 0) AS c FROM stock_movements " +
                        "WHERE reference_type = 'BILL' AND reference_no IS NOT NULL GROUP BY reference_no");
        for (Map<String, Object> row : costRows) {
            costByBill.put(String.valueOf(row.get("reference_no")), Money.nz((BigDecimal) row.get("c")));
        }
        List<ProfitRow> rows = new ArrayList<>();
        BigDecimal totalRevenue = BigDecimal.ZERO;
        BigDecimal totalCost = BigDecimal.ZERO;
        for (Bill b : billRepository.findAllBetween(from, to)) {
            BigDecimal revenue = Money.scale(Money.nz(b.getSubtotal()).subtract(Money.nz(b.getDiscount())));
            BigDecimal cost = Money.scale(costByBill.getOrDefault(b.getBillNo(), BigDecimal.ZERO));
            rows.add(new ProfitRow(b.getBillDate(), b.getBillNo(), b.getParty().getName(), revenue, cost,
                    Money.scale(revenue.subtract(cost))));
            totalRevenue = totalRevenue.add(revenue);
            totalCost = totalCost.add(cost);
        }
        return new ProfitReport(from, to, Money.scale(totalRevenue), Money.scale(totalCost),
                Money.scale(totalRevenue.subtract(totalCost)), rows);
    }
}
