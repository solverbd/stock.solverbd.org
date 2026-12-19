package com.solverbd.billchallan.dashboard;

import com.solverbd.billchallan.common.util.Money;
import com.solverbd.billchallan.dashboard.dto.DashboardDtos.ActivityItem;
import com.solverbd.billchallan.dashboard.dto.DashboardDtos.DashboardResponse;
import com.solverbd.billchallan.dashboard.dto.DashboardDtos.Kpi;
import com.solverbd.billchallan.dashboard.dto.DashboardDtos.LowStockItem;
import com.solverbd.billchallan.dashboard.dto.DashboardDtos.MonthPoint;
import com.solverbd.billchallan.dashboard.dto.DashboardDtos.StatusSlice;
import com.solverbd.billchallan.dashboard.dto.DashboardDtos.TopParty;
import com.solverbd.billchallan.finance.MoneyReceipt;
import com.solverbd.billchallan.finance.MoneyReceiptRepository;
import com.solverbd.billchallan.party.PartyRepository;
import com.solverbd.billchallan.product.Product;
import com.solverbd.billchallan.product.ProductRepository;
import com.solverbd.billchallan.sales.Bill;
import com.solverbd.billchallan.sales.BillRepository;
import org.springframework.data.domain.PageRequest;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;

import java.math.BigDecimal;
import java.time.LocalDate;
import java.time.OffsetDateTime;
import java.time.YearMonth;
import java.time.format.DateTimeFormatter;
import java.util.ArrayList;
import java.util.Comparator;
import java.util.LinkedHashMap;
import java.util.List;
import java.util.Map;

@Service
public class DashboardService {

    private final BillRepository billRepository;
    private final MoneyReceiptRepository receiptRepository;
    private final ProductRepository productRepository;
    private final PartyRepository partyRepository;

    public DashboardService(BillRepository billRepository, MoneyReceiptRepository receiptRepository,
                            ProductRepository productRepository, PartyRepository partyRepository) {
        this.billRepository = billRepository;
        this.receiptRepository = receiptRepository;
        this.productRepository = productRepository;
        this.partyRepository = partyRepository;
    }

    @Transactional(readOnly = true)
    public DashboardResponse overview() {
        LocalDate today = LocalDate.now();
        LocalDate monthStart = today.withDayOfMonth(1);
        LocalDate yearStart = LocalDate.of(today.getYear(), 1, 1);

        List<Kpi> kpis = kpis();
        return new DashboardResponse(kpis, monthlyTrend(today), statusBreakdown(yearStart, today),
                topParties(yearStart, today), recentActivity(), lowStock(), dailyTrend(today),
                OffsetDateTime.now().toString());
    }

    public List<Kpi> kpis() {
        LocalDate today = LocalDate.now();
        LocalDate monthStart = today.withDayOfMonth(1);
        long activeBills = billRepository.countActive();
        long lowStockCount = productRepository.countLowStock();
        List<Kpi> kpis = new ArrayList<>();
        kpis.add(new Kpi("totalDue", "Total Outstanding Due", Money.scale(Money.nz(billRepository.totalDue())), "BDT", "bi-exclamation-circle", "danger"));
        kpis.add(new Kpi("monthSales", "Sales This Month", Money.scale(Money.nz(billRepository.sumTotalBetween(monthStart, today))), "BDT", "bi-graph-up-arrow", "primary"));
        kpis.add(new Kpi("todaySales", "Sales Today", Money.scale(Money.nz(billRepository.sumTotalBetween(today, today))), "BDT", "bi-cash-coin", "success"));
        kpis.add(new Kpi("monthCollected", "Collected This Month", Money.scale(Money.nz(receiptRepository.sumBetween(monthStart, today))), "BDT", "bi-wallet2", "info"));
        kpis.add(new Kpi("monthVat", "VAT This Month", Money.scale(Money.nz(billRepository.sumVatBetween(monthStart, today))), "BDT", "bi-receipt", "secondary"));
        kpis.add(new Kpi("monthAit", "AIT This Month", Money.scale(Money.nz(billRepository.sumAitBetween(monthStart, today))), "BDT", "bi-percent", "secondary"));
        kpis.add(new Kpi("activeBills", "Active Bills", BigDecimal.valueOf(activeBills), "COUNT", "bi-file-earmark-text", "dark"));
        kpis.add(new Kpi("stockValue", "Stock Value", Money.scale(Money.nz(productRepository.totalStockValue())), "BDT", "bi-box-seam", "primary"));
        kpis.add(new Kpi("lowStockCount", "Low Stock Items", BigDecimal.valueOf(lowStockCount), "COUNT", "bi-exclamation-triangle", "warning"));
        kpis.add(new Kpi("activeParties", "Active Parties", BigDecimal.valueOf(partyRepository.countByIsActiveTrue()), "COUNT", "bi-people", "success"));
        return kpis;
    }

    public Map<String, BigDecimal> kpiMap() {
        LocalDate today = LocalDate.now();
        LocalDate monthStart = today.withDayOfMonth(1);
        Map<String, BigDecimal> m = new LinkedHashMap<>();
        m.put("todaySales", Money.nz(billRepository.sumTotalBetween(today, today)));
        m.put("monthSales", Money.nz(billRepository.sumTotalBetween(monthStart, today)));
        m.put("monthCollected", Money.nz(receiptRepository.sumBetween(monthStart, today)));
        m.put("totalDue", Money.nz(billRepository.totalDue()));
        m.put("monthVat", Money.nz(billRepository.sumVatBetween(monthStart, today)));
        m.put("monthAit", Money.nz(billRepository.sumAitBetween(monthStart, today)));
        m.put("activeBills", BigDecimal.valueOf(billRepository.countActive()));
        m.put("lowStockCount", BigDecimal.valueOf(productRepository.countLowStock()));
        m.put("stockValue", Money.nz(productRepository.totalStockValue()));
        m.put("activeParties", BigDecimal.valueOf(partyRepository.countByIsActiveTrue()));
        m.put("monthDue", Money.nz(billRepository.sumDueBetween(monthStart, today)));
        return m;
    }

    private List<MonthPoint> monthlyTrend(LocalDate today) {
        List<MonthPoint> points = new ArrayList<>();
        DateTimeFormatter fmt = DateTimeFormatter.ofPattern("MMM yy");
        YearMonth current = YearMonth.from(today);
        for (int i = 11; i >= 0; i--) {
            YearMonth ym = current.minusMonths(i);
            LocalDate from = ym.atDay(1);
            LocalDate to = ym.atEndOfMonth();
            if (to.isAfter(today)) {
                to = today;
            }
            points.add(new MonthPoint(ym.format(fmt),
                    Money.scale(Money.nz(billRepository.sumTotalBetween(from, to))),
                    Money.scale(Money.nz(receiptRepository.sumBetween(from, to))),
                    Money.scale(Money.nz(billRepository.sumDueBetween(from, to)))));
        }
        return points;
    }

    private List<MonthPoint> dailyTrend(LocalDate today) {
        List<MonthPoint> points = new ArrayList<>();
        DateTimeFormatter fmt = DateTimeFormatter.ofPattern("dd MMM");
        for (int i = 29; i >= 0; i--) {
            LocalDate d = today.minusDays(i);
            points.add(new MonthPoint(d.format(fmt),
                    Money.scale(Money.nz(billRepository.sumTotalBetween(d, d))),
                    Money.scale(Money.nz(receiptRepository.sumBetween(d, d))),
                    Money.scale(Money.nz(billRepository.sumDueBetween(d, d)))));
        }
        return points;
    }

    private List<StatusSlice> statusBreakdown(LocalDate from, LocalDate to) {
        Map<String, StatusSlice> map = new LinkedHashMap<>();
        for (Bill b : billRepository.findAllBetween(from, to)) {
            StatusSlice cur = map.getOrDefault(b.getStatus(), new StatusSlice(b.getStatus(), 0, BigDecimal.ZERO));
            map.put(b.getStatus(), new StatusSlice(b.getStatus(), cur.count() + 1,
                    Money.scale(cur.amount().add(Money.nz(b.getTotalAmount())))));
        }
        return new ArrayList<>(map.values());
    }

    private List<TopParty> topParties(LocalDate from, LocalDate to) {
        Map<String, TopParty> map = new LinkedHashMap<>();
        for (Bill b : billRepository.findAllBetween(from, to)) {
            String name = b.getParty().getName();
            TopParty cur = map.getOrDefault(name, new TopParty(name, BigDecimal.ZERO, 0));
            map.put(name, new TopParty(name, Money.scale(cur.amount().add(Money.nz(b.getTotalAmount()))), cur.bills() + 1));
        }
        return map.values().stream()
                .sorted(Comparator.comparing(TopParty::amount).reversed())
                .limit(6)
                .toList();
    }

    private List<ActivityItem> recentActivity() {
        List<ActivityItem> items = new ArrayList<>();
        for (Bill b : billRepository.findRecent(PageRequest.of(0, 5))) {
            items.add(new ActivityItem("bill", b.getBillNo(), "Bill " + b.getBillType(), b.getParty().getName(),
                    Money.scale(b.getTotalAmount()), b.getBillDate(), b.getStatus()));
        }
        for (MoneyReceipt r : receiptRepository.findRecent(PageRequest.of(0, 5))) {
            items.add(new ActivityItem("receipt", r.getReceiptNo(), "Money receipt", r.getParty().getName(),
                    Money.scale(r.getAmount()), r.getReceiptDate(), r.getPaymentMethod()));
        }
        items.sort(Comparator.comparing(ActivityItem::date).reversed());
        return items.size() > 8 ? items.subList(0, 8) : items;
    }

    private List<LowStockItem> lowStock() {
        return productRepository.findLowStock().stream().limit(6)
                .map(p -> new LowStockItem(p.getId(), p.getCode(), p.getName(), Money.scale(p.getStockQty()),
                        Money.scale(p.getReorderLevel()), p.getUnit()))
                .toList();
    }
}
