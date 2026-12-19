package com.solverbd.billchallan.report.dto;

import java.math.BigDecimal;
import java.time.LocalDate;
import java.util.List;

public final class ReportDtos {

    private ReportDtos() {
    }

    public record SummaryCard(String label, BigDecimal value, String kind) {
    }

    public record SalesRow(LocalDate date, String billNo, String partyName, String billType, String status,
                           BigDecimal subtotal, BigDecimal discount, BigDecimal vatAmount, BigDecimal aitAmount,
                           BigDecimal totalAmount, BigDecimal paidAmount, BigDecimal dueAmount) {
    }

    public record VatRow(String entryType, LocalDate date, String documentNo, String partyName, String billNo,
                         String vatType, BigDecimal baseAmount, BigDecimal vatAmount, BigDecimal aitAmount,
                         String vatStatus) {
    }

    public record PendingRow(String billNo, LocalDate billDate, String partyName, String billType, BigDecimal totalAmount,
                             BigDecimal paidAmount, BigDecimal dueAmount, long daysOverdue) {
    }

    public record PartyLedgerRow(LocalDate date, String entryType, String referenceNo, String description,
                                 BigDecimal debit, BigDecimal credit, BigDecimal runningBalance) {
    }

    public record PartyLedgerReport(Long partyId, String partyName, LocalDate from, LocalDate to,
                                    BigDecimal openingBalance, BigDecimal totalDebit, BigDecimal totalCredit,
                                    BigDecimal closingBalance, List<PartyLedgerRow> rows) {
    }

    public record StockReportRow(String code, String name, String category, String unit, BigDecimal stockQty,
                                 BigDecimal reorderLevel, BigDecimal purchasePrice, BigDecimal stockValue, boolean lowStock) {
    }

    public record ProfitRow(LocalDate date, String billNo, String partyName, BigDecimal revenue, BigDecimal cost,
                            BigDecimal profit) {
    }

    public record ProfitReport(LocalDate from, LocalDate to, BigDecimal totalRevenue, BigDecimal totalCost,
                               BigDecimal totalProfit, List<ProfitRow> rows) {
    }
}
