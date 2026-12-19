package com.solverbd.billchallan.web;

import com.solverbd.billchallan.common.dto.PageResponse;
import com.solverbd.billchallan.party.PartyService;
import com.solverbd.billchallan.party.dto.PartyDtos.PartyOption;
import com.solverbd.billchallan.party.dto.PartyDtos.PartyRequest;
import com.solverbd.billchallan.party.dto.PartyDtos.PartyResponse;
import com.solverbd.billchallan.report.ReportService;
import com.solverbd.billchallan.report.dto.ReportDtos.PartyLedgerReport;
import jakarta.validation.Valid;
import org.springframework.http.HttpStatus;
import org.springframework.http.ResponseEntity;
import org.springframework.security.access.prepost.PreAuthorize;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.PathVariable;
import org.springframework.web.bind.annotation.PostMapping;
import org.springframework.web.bind.annotation.PutMapping;
import org.springframework.web.bind.annotation.RequestBody;
import org.springframework.web.bind.annotation.RequestMapping;
import org.springframework.web.bind.annotation.RequestParam;
import org.springframework.web.bind.annotation.RestController;

import java.time.LocalDate;
import java.util.List;
import java.util.Map;

@RestController
@RequestMapping("/api/parties")
public class PartyApiController {

    private final PartyService partyService;
    private final ReportService reportService;

    public PartyApiController(PartyService partyService, ReportService reportService) {
        this.partyService = partyService;
        this.reportService = reportService;
    }

    @GetMapping
    @PreAuthorize("hasAuthority('parties.manage') or hasAuthority('bills.manage') or hasAuthority('money_receipts.manage') or hasAuthority('quotations.manage') or hasAuthority('work_orders.manage') or hasAuthority('parcels.manage') or hasAuthority('sales_returns.manage') or hasAuthority('reports.view')")
    public PageResponse<PartyResponse> list(@RequestParam(required = false) String search,
                                            @RequestParam(required = false) String type,
                                            @RequestParam(required = false) Boolean active,
                                            @RequestParam(defaultValue = "0") int page,
                                            @RequestParam(defaultValue = "10") int size) {
        return PageResponse.of(partyService.search(search, type, active, PageUtils.pageable(page, size, "name", "asc", "name")),
                partyService::toResponse);
    }

    @GetMapping("/options")
    public List<PartyOption> options(@RequestParam(required = false) String type) {
        return partyService.options(type);
    }

    @GetMapping("/{id}")
    @PreAuthorize("hasAuthority('parties.manage') or hasAuthority('reports.view')")
    public PartyResponse get(@PathVariable Long id) {
        return partyService.toResponse(partyService.get(id));
    }

    @GetMapping("/{id}/ledger")
    @PreAuthorize("hasAuthority('parties.manage') or hasAuthority('reports.view')")
    public PartyLedgerReport ledger(@PathVariable Long id,
                                    @RequestParam(required = false) LocalDate from,
                                    @RequestParam(required = false) LocalDate to) {
        LocalDate end = to == null ? LocalDate.now() : to;
        LocalDate start = from == null ? end.withDayOfMonth(1) : from;
        return reportService.partyLedger(id, start, end);
    }

    @PostMapping
    @PreAuthorize("hasAuthority('parties.manage')")
    public ResponseEntity<PartyResponse> create(@Valid @RequestBody PartyRequest request) {
        return ResponseEntity.status(HttpStatus.CREATED).body(partyService.toResponse(partyService.create(request)));
    }

    @PutMapping("/{id}")
    @PreAuthorize("hasAuthority('parties.manage')")
    public PartyResponse update(@PathVariable Long id, @Valid @RequestBody PartyRequest request) {
        return partyService.toResponse(partyService.update(id, request));
    }

    @PostMapping("/{id}/toggle")
    @PreAuthorize("hasAuthority('parties.manage')")
    public Map<String, Object> toggle(@PathVariable Long id) {
        partyService.toggle(id);
        return Map.of("success", true);
    }
}
