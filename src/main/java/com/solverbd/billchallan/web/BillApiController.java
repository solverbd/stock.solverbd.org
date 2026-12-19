package com.solverbd.billchallan.web;

import com.solverbd.billchallan.common.dto.PageResponse;
import com.solverbd.billchallan.common.exception.BusinessException;
import com.solverbd.billchallan.sales.BillService;
import com.solverbd.billchallan.sales.dto.SalesDtos.BillRequest;
import com.solverbd.billchallan.sales.dto.SalesDtos.BillResponse;
import com.solverbd.billchallan.sales.dto.SalesDtos.ChallanRequest;
import com.solverbd.billchallan.sales.dto.SalesDtos.ChallanResponse;
import com.solverbd.billchallan.security.CurrentUser;
import jakarta.validation.Valid;
import org.springframework.http.HttpStatus;
import org.springframework.http.MediaType;
import org.springframework.http.ResponseEntity;
import org.springframework.security.access.prepost.PreAuthorize;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.PathVariable;
import org.springframework.web.bind.annotation.PostMapping;
import org.springframework.web.bind.annotation.PutMapping;
import org.springframework.web.bind.annotation.RequestBody;
import org.springframework.web.bind.annotation.RequestMapping;
import org.springframework.web.bind.annotation.RequestParam;
import org.springframework.web.bind.annotation.RequestPart;
import org.springframework.web.bind.annotation.RestController;
import org.springframework.web.multipart.MultipartFile;

import java.time.LocalDate;
import java.util.Map;

@RestController
@RequestMapping("/api/bills")
public class BillApiController {

    private final BillService billService;
    private final CurrentUser currentUser;

    public BillApiController(BillService billService, CurrentUser currentUser) {
        this.billService = billService;
        this.currentUser = currentUser;
    }

    @GetMapping
    @PreAuthorize("hasAuthority('bills.manage')")
    public PageResponse<BillResponse> list(@RequestParam(required = false) String search,
                                           @RequestParam(required = false) Long partyId,
                                           @RequestParam(required = false) String status,
                                           @RequestParam(required = false) LocalDate from,
                                           @RequestParam(required = false) LocalDate to,
                                           @RequestParam(defaultValue = "0") int page,
                                           @RequestParam(defaultValue = "10") int size) {
        return PageResponse.of(billService.search(search, partyId, status, from, to, PageUtils.pageable(page, size)),
                b -> billService.billResponse(b.getId()));
    }

    @GetMapping("/{id}")
    @PreAuthorize("hasAuthority('bills.manage')")
    public BillResponse get(@PathVariable Long id) {
        return billService.billResponse(id);
    }

    @PostMapping(consumes = MediaType.MULTIPART_FORM_DATA_VALUE)
    @PreAuthorize("hasAuthority('bills.manage')")
    public ResponseEntity<BillResponse> create(@Valid @RequestPart("data") BillRequest request,
                                               @RequestPart(value = "file", required = false) MultipartFile file) {
        var bill = billService.create(request, file);
        return ResponseEntity.status(HttpStatus.CREATED).body(billService.billResponse(bill.getId()));
    }

    @PutMapping(value = "/{id}", consumes = MediaType.MULTIPART_FORM_DATA_VALUE)
    @PreAuthorize("hasAuthority('bills.manage')")
    public BillResponse update(@PathVariable Long id, @Valid @RequestPart("data") BillRequest request,
                               @RequestPart(value = "file", required = false) MultipartFile file) {
        billService.update(id, request, file);
        return billService.billResponse(id);
    }

    @PostMapping("/{id}/lock")
    @PreAuthorize("hasAuthority('bills.manage')")
    public BillResponse lock(@PathVariable Long id) {
        billService.lock(id);
        return billService.billResponse(id);
    }

    @PostMapping("/{id}/unlock")
    @PreAuthorize("hasAuthority('bills.unlock')")
    public BillResponse unlock(@PathVariable Long id) {
        if (!currentUser.hasPermission("bills.unlock")) {
            throw new BusinessException("ACCESS_DENIED", "You do not have permission to unlock bills.");
        }
        billService.unlock(id);
        return billService.billResponse(id);
    }

    @PostMapping("/{id}/cancel")
    @PreAuthorize("hasAuthority('bills.manage')")
    public Map<String, Object> cancel(@PathVariable Long id) {
        billService.cancel(id);
        return Map.of("success", true);
    }

    // ---------- Challans ----------

    @GetMapping("/challans")
    @PreAuthorize("hasAuthority('bills.manage')")
    public PageResponse<ChallanResponse> challans(@RequestParam(required = false) String search,
                                                  @RequestParam(required = false) Long partyId,
                                                  @RequestParam(required = false) LocalDate from,
                                                  @RequestParam(required = false) LocalDate to,
                                                  @RequestParam(defaultValue = "0") int page,
                                                  @RequestParam(defaultValue = "10") int size) {
        return PageResponse.of(billService.searchChallans(search, partyId, from, to, PageUtils.pageable(page, size)),
                c -> billService.challanResponse(c.getId()));
    }

    @GetMapping("/challans/{id}")
    @PreAuthorize("hasAuthority('bills.manage')")
    public ChallanResponse challan(@PathVariable Long id) {
        return billService.challanResponse(id);
    }

    @PutMapping("/challans/{id}")
    @PreAuthorize("hasAuthority('bills.manage')")
    public ChallanResponse updateChallan(@PathVariable Long id, @Valid @RequestBody ChallanRequest request) {
        billService.updateChallan(id, request);
        return billService.challanResponse(id);
    }
}
