package com.solverbd.billchallan.web;

import com.solverbd.billchallan.common.dto.PageResponse;
import com.solverbd.billchallan.quotation.QuotationService;
import com.solverbd.billchallan.quotation.dto.QuotationDtos.QuotationRequest;
import com.solverbd.billchallan.quotation.dto.QuotationDtos.QuotationResponse;
import com.solverbd.billchallan.quotation.dto.QuotationDtos.StatusRequest;
import jakarta.validation.Valid;
import org.springframework.http.HttpStatus;
import org.springframework.http.ResponseEntity;
import org.springframework.security.access.prepost.PreAuthorize;
import org.springframework.web.bind.annotation.DeleteMapping;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.PathVariable;
import org.springframework.web.bind.annotation.PostMapping;
import org.springframework.web.bind.annotation.PutMapping;
import org.springframework.web.bind.annotation.RequestBody;
import org.springframework.web.bind.annotation.RequestMapping;
import org.springframework.web.bind.annotation.RequestParam;
import org.springframework.web.bind.annotation.RestController;

import java.time.LocalDate;
import java.util.Map;

@RestController
@RequestMapping("/api/quotations")
public class QuotationApiController {

    private final QuotationService quotationService;

    public QuotationApiController(QuotationService quotationService) {
        this.quotationService = quotationService;
    }

    @GetMapping
    @PreAuthorize("hasAuthority('quotations.manage') or hasAuthority('bills.manage')")
    public PageResponse<QuotationResponse> list(@RequestParam(required = false) String search,
                                                @RequestParam(required = false) Long partyId,
                                                @RequestParam(required = false) String status,
                                                @RequestParam(required = false) LocalDate from,
                                                @RequestParam(required = false) LocalDate to,
                                                @RequestParam(defaultValue = "0") int page,
                                                @RequestParam(defaultValue = "10") int size) {
        return PageResponse.of(quotationService.search(search, partyId, status, from, to,
                PageUtils.pageable(page, size)), q -> quotationService.quotationResponse(q.getId()));
    }

    @GetMapping("/{id}")
    @PreAuthorize("hasAuthority('quotations.manage') or hasAuthority('bills.manage')")
    public QuotationResponse get(@PathVariable Long id) {
        return quotationService.quotationResponse(id);
    }

    @PostMapping
    @PreAuthorize("hasAuthority('quotations.manage')")
    public ResponseEntity<QuotationResponse> create(@Valid @RequestBody QuotationRequest request) {
        var q = quotationService.create(request);
        return ResponseEntity.status(HttpStatus.CREATED).body(quotationService.quotationResponse(q.getId()));
    }

    @PutMapping("/{id}")
    @PreAuthorize("hasAuthority('quotations.manage')")
    public QuotationResponse update(@PathVariable Long id, @Valid @RequestBody QuotationRequest request) {
        quotationService.update(id, request);
        return quotationService.quotationResponse(id);
    }

    @PostMapping("/{id}/status")
    @PreAuthorize("hasAuthority('quotations.manage')")
    public QuotationResponse updateStatus(@PathVariable Long id, @Valid @RequestBody StatusRequest request) {
        quotationService.updateStatus(id, request);
        return quotationService.quotationResponse(id);
    }

    @DeleteMapping("/{id}")
    @PreAuthorize("hasAuthority('quotations.manage')")
    public Map<String, Object> delete(@PathVariable Long id) {
        quotationService.delete(id);
        return Map.of("success", true);
    }
}
