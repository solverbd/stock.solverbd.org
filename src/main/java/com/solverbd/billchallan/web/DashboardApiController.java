package com.solverbd.billchallan.web;

import com.solverbd.billchallan.dashboard.DashboardService;
import com.solverbd.billchallan.dashboard.dto.DashboardDtos.DashboardResponse;
import org.springframework.security.access.prepost.PreAuthorize;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.RequestMapping;
import org.springframework.web.bind.annotation.RestController;

import java.util.Map;

@RestController
@RequestMapping("/api/dashboard")
public class DashboardApiController {

    private final DashboardService dashboardService;

    public DashboardApiController(DashboardService dashboardService) {
        this.dashboardService = dashboardService;
    }

    @GetMapping("/overview")
    public DashboardResponse overview() {
        return dashboardService.overview();
    }

    @GetMapping("/kpis")
    public Map<String, java.math.BigDecimal> kpis() {
        return dashboardService.kpiMap();
    }
}
