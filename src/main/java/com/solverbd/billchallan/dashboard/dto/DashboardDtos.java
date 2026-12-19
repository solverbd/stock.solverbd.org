package com.solverbd.billchallan.dashboard.dto;

import java.math.BigDecimal;
import java.time.LocalDate;
import java.util.List;

public final class DashboardDtos {

    private DashboardDtos() {
    }

    public record Kpi(String key, String label, BigDecimal value, String unit, String icon, String tone) {
    }

    public record MonthPoint(String month, BigDecimal sales, BigDecimal collected, BigDecimal due) {
    }

    public record StatusSlice(String status, long count, BigDecimal amount) {
    }

    public record TopParty(String name, BigDecimal amount, long bills) {
    }

    public record ActivityItem(String kind, String reference, String title, String party, BigDecimal amount,
                               LocalDate date, String status) {
    }

    public record LowStockItem(Long id, String code, String name, BigDecimal stockQty, BigDecimal reorderLevel, String unit) {
    }

    public record DashboardResponse(List<Kpi> kpis, List<MonthPoint> monthlyTrend, List<StatusSlice> statusBreakdown,
                                    List<TopParty> topParties, List<ActivityItem> recentActivity,
                                    List<LowStockItem> lowStock, List<MonthPoint> dailyTrend, String generatedAt) {
    }
}
