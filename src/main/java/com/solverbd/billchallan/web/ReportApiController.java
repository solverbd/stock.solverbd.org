package com.solverbd.billchallan.web;

import com.solverbd.billchallan.report.ReportService;
import com.solverbd.billchallan.report.dto.ReportDtos.PartyLedgerReport;
import com.solverbd.billchallan.report.dto.ReportDtos.PendingRow;
import com.solverbd.billchallan.report.dto.ReportDtos.ProfitReport;
import com.solverbd.billchallan.report.dto.ReportDtos.SalesRow;
import com.solverbd.billchallan.report.dto.ReportDtos.StockReportRow;
import com.solverbd.billchallan.report.dto.ReportDtos.VatRow;
import org.springframework.security.access.prepost.PreAuthorize;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.PathVariable;
import org.springframework.web.bind.annotation.RequestMapping;
import org.springframework.web.bind.annotation.RequestParam;
import org.springframework.web.bind.annotation.RestController;

import java.time.LocalDate;
import java.util.List;

@RestController
@RequestMapping("/api/reports")
@PreAuthorize("hasAuthority('reports.view')")
public class ReportApiController {

    private final ReportService reportService;

    public ReportApiController(ReportService reportService) {
        this.reportService = reportService;
    }

    @GetMapping("/sales")
    public List<SalesRow> sales(@RequestParam(required = false) LocalDate from,
                                @RequestParam(required = false) LocalDate to,
                                @RequestParam(required = false) Long partyId) {
        return reportService.sales(fromOrMonthStart(from), toOrToday(to), partyId);
    }

    @GetMapping("/vat")
    public List<VatRow> vat(@RequestParam(required = false) LocalDate from,
                            @RequestParam(required = false) LocalDate to,
                            @RequestParam(required = false) String vatStatus) {
        return reportService.vat(fromOrMonthStart(from), toOrToday(to), vatStatus);
    }

    @GetMapping("/pending")
    public List<PendingRow> pending(@RequestParam(required = false) Long partyId,
                                    @RequestParam(required = false) LocalDate asOf) {
        return reportService.pending(partyId, asOf);
    }

    @GetMapping("/party-ledger/{partyId}")
    public PartyLedgerReport partyLedger(@PathVariable Long partyId,
                                         @RequestParam(required = false) LocalDate from,
                                         @RequestParam(required = false) LocalDate to) {
        return reportService.partyLedger(partyId, fromOrMonthStart(from), toOrToday(to));
    }

    @GetMapping("/stock")
    public List<StockReportRow> stock() {
        return reportService.stock();
    }

    @GetMapping("/profit")
    public ProfitReport profit(@RequestParam(required = false) LocalDate from,
                               @RequestParam(required = false) LocalDate to) {
        return reportService.profit(fromOrMonthStart(from), toOrToday(to));
    }

    private LocalDate fromOrMonthStart(LocalDate from) {
        return from == null ? LocalDate.now().withDayOfMonth(1) : from;
    }

    private LocalDate toOrToday(LocalDate to) {
        return to == null ? LocalDate.now() : to;
    }
}
