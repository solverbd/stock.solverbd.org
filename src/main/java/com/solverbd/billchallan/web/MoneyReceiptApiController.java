package com.solverbd.billchallan.web;

import com.solverbd.billchallan.common.dto.PageResponse;
import com.solverbd.billchallan.finance.MoneyReceiptService;
import com.solverbd.billchallan.finance.dto.FinanceDtos.DueBillOption;
import com.solverbd.billchallan.finance.dto.FinanceDtos.MoneyReceiptRequest;
import com.solverbd.billchallan.finance.dto.FinanceDtos.MoneyReceiptResponse;
import com.solverbd.billchallan.security.CurrentUser;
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
@RequestMapping("/api/money-receipts")
public class MoneyReceiptApiController {

    private final MoneyReceiptService receiptService;
    private final CurrentUser currentUser;

    public MoneyReceiptApiController(MoneyReceiptService receiptService, CurrentUser currentUser) {
        this.receiptService = receiptService;
        this.currentUser = currentUser;
    }

    @GetMapping
    @PreAuthorize("hasAuthority('money_receipts.manage')")
    public PageResponse<MoneyReceiptResponse> list(@RequestParam(required = false) String search,
                                                   @RequestParam(required = false) Long partyId,
                                                   @RequestParam(required = false) String method,
                                                   @RequestParam(required = false) LocalDate from,
                                                   @RequestParam(required = false) LocalDate to,
                                                   @RequestParam(defaultValue = "0") int page,
                                                   @RequestParam(defaultValue = "10") int size) {
        return PageResponse.of(receiptService.search(search, partyId, method, from, to, PageUtils.pageable(page, size)),
                r -> receiptService.receiptResponse(r.getId()));
    }

    @GetMapping("/{id}")
    @PreAuthorize("hasAuthority('money_receipts.manage')")
    public MoneyReceiptResponse get(@PathVariable Long id) {
        return receiptService.receiptResponse(id);
    }

    @GetMapping("/due-bills")
    public List<DueBillOption> dueBills(@RequestParam Long partyId) {
        return receiptService.dueBills(partyId);
    }

    @PostMapping
    @PreAuthorize("hasAuthority('money_receipts.manage')")
    public ResponseEntity<MoneyReceiptResponse> create(@Valid @RequestBody MoneyReceiptRequest request) {
        var saved = receiptService.create(request);
        return ResponseEntity.status(HttpStatus.CREATED).body(receiptService.receiptResponse(saved.getId()));
    }

    @PutMapping("/{id}")
    @PreAuthorize("hasAuthority('money_receipts.manage')")
    public MoneyReceiptResponse update(@PathVariable Long id, @Valid @RequestBody MoneyReceiptRequest request) {
        receiptService.update(id, request);
        return receiptService.receiptResponse(id);
    }

    @PostMapping("/{id}/lock")
    @PreAuthorize("hasAuthority('money_receipts.manage')")
    public MoneyReceiptResponse lock(@PathVariable Long id) {
        receiptService.lock(id);
        return receiptService.receiptResponse(id);
    }

    @PostMapping("/{id}/unlock")
    @PreAuthorize("hasAuthority('bills.unlock')")
    public MoneyReceiptResponse unlock(@PathVariable Long id) {
        receiptService.unlock(id);
        return receiptService.receiptResponse(id);
    }

    @PostMapping("/{id}/cancel")
    @PreAuthorize("hasAuthority('money_receipts.manage')")
    public Map<String, Object> cancel(@PathVariable Long id) {
        receiptService.cancel(id);
        return Map.of("success", true);
    }
}
