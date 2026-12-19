package com.solverbd.billchallan.web;

import com.solverbd.billchallan.common.dto.PageResponse;
import com.solverbd.billchallan.salesreturn.SalesReturnService;
import com.solverbd.billchallan.salesreturn.dto.SalesReturnDtos.SalesReturnRequest;
import com.solverbd.billchallan.salesreturn.dto.SalesReturnDtos.SalesReturnResponse;
import jakarta.validation.Valid;
import org.springframework.http.HttpStatus;
import org.springframework.http.ResponseEntity;
import org.springframework.security.access.prepost.PreAuthorize;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.PathVariable;
import org.springframework.web.bind.annotation.PostMapping;
import org.springframework.web.bind.annotation.RequestBody;
import org.springframework.web.bind.annotation.RequestMapping;
import org.springframework.web.bind.annotation.RequestParam;
import org.springframework.web.bind.annotation.RestController;

import java.time.LocalDate;
import java.util.Map;

@RestController
@RequestMapping("/api/sales-returns")
public class SalesReturnApiController {

    private final SalesReturnService salesReturnService;

    public SalesReturnApiController(SalesReturnService salesReturnService) {
        this.salesReturnService = salesReturnService;
    }

    @GetMapping
    @PreAuthorize("hasAuthority('sales_returns.manage')")
    public PageResponse<SalesReturnResponse> list(@RequestParam(required = false) String search,
                                                  @RequestParam(required = false) Long partyId,
                                                  @RequestParam(required = false) LocalDate from,
                                                  @RequestParam(required = false) LocalDate to,
                                                  @RequestParam(defaultValue = "0") int page,
                                                  @RequestParam(defaultValue = "10") int size) {
        return PageResponse.of(salesReturnService.search(search, partyId, from, to, PageUtils.pageable(page, size)),
                r -> salesReturnService.returnResponse(r.getId()));
    }

    @GetMapping("/{id}")
    @PreAuthorize("hasAuthority('sales_returns.manage')")
    public SalesReturnResponse get(@PathVariable Long id) {
        return salesReturnService.returnResponse(id);
    }

    @PostMapping
    @PreAuthorize("hasAuthority('sales_returns.manage')")
    public ResponseEntity<SalesReturnResponse> create(@Valid @RequestBody SalesReturnRequest request) {
        var saved = salesReturnService.create(request);
        return ResponseEntity.status(HttpStatus.CREATED).body(salesReturnService.returnResponse(saved.getId()));
    }

    @PostMapping("/{id}/cancel")
    @PreAuthorize("hasAuthority('sales_returns.manage')")
    public Map<String, Object> cancel(@PathVariable Long id) {
        salesReturnService.cancel(id);
        return Map.of("success", true);
    }
}
