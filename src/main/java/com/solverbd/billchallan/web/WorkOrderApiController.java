package com.solverbd.billchallan.web;

import com.solverbd.billchallan.common.dto.PageResponse;
import com.solverbd.billchallan.sales.WorkOrderService;
import com.solverbd.billchallan.sales.dto.SalesDtos.WorkOrderRequest;
import com.solverbd.billchallan.sales.dto.SalesDtos.WorkOrderResponse;
import jakarta.validation.Valid;
import org.springframework.http.HttpStatus;
import org.springframework.http.MediaType;
import org.springframework.http.ResponseEntity;
import org.springframework.security.access.prepost.PreAuthorize;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.PathVariable;
import org.springframework.web.bind.annotation.PostMapping;
import org.springframework.web.bind.annotation.PutMapping;
import org.springframework.web.bind.annotation.RequestMapping;
import org.springframework.web.bind.annotation.RequestParam;
import org.springframework.web.bind.annotation.RequestPart;
import org.springframework.web.bind.annotation.RestController;
import org.springframework.web.multipart.MultipartFile;

import java.time.LocalDate;
import java.util.List;
import java.util.Map;

@RestController
@RequestMapping("/api/work-orders")
public class WorkOrderApiController {

    private final WorkOrderService workOrderService;

    public WorkOrderApiController(WorkOrderService workOrderService) {
        this.workOrderService = workOrderService;
    }

    @GetMapping
    @PreAuthorize("hasAuthority('work_orders.manage') or hasAuthority('bills.manage')")
    public PageResponse<WorkOrderResponse> list(@RequestParam(required = false) String search,
                                                @RequestParam(required = false) Long partyId,
                                                @RequestParam(required = false) String status,
                                                @RequestParam(required = false) LocalDate from,
                                                @RequestParam(required = false) LocalDate to,
                                                @RequestParam(defaultValue = "0") int page,
                                                @RequestParam(defaultValue = "10") int size) {
        return PageResponse.of(workOrderService.search(search, partyId, status, from, to,
                        PageUtils.pageable(page, size)), workOrderService::toResponse);
    }

    @GetMapping("/open")
    @PreAuthorize("hasAuthority('work_orders.manage') or hasAuthority('bills.manage')")
    public List<WorkOrderResponse> openByParty(@RequestParam Long partyId) {
        return workOrderService.openForParty(partyId).stream().map(workOrderService::toResponse).toList();
    }

    @GetMapping("/{id}")
    @PreAuthorize("hasAuthority('work_orders.manage') or hasAuthority('bills.manage')")
    public WorkOrderResponse get(@PathVariable Long id) {
        return workOrderService.toResponse(workOrderService.get(id));
    }

    @PostMapping(consumes = MediaType.MULTIPART_FORM_DATA_VALUE)
    @PreAuthorize("hasAuthority('work_orders.manage') or hasAuthority('bills.manage')")
    public ResponseEntity<WorkOrderResponse> create(@Valid @RequestPart("data") WorkOrderRequest request,
                                                    @RequestPart(value = "file", required = false) MultipartFile file) {
        return ResponseEntity.status(HttpStatus.CREATED).body(workOrderService.toResponse(workOrderService.create(request, file)));
    }

    @PutMapping(value = "/{id}", consumes = MediaType.MULTIPART_FORM_DATA_VALUE)
    @PreAuthorize("hasAuthority('work_orders.manage') or hasAuthority('bills.manage')")
    public WorkOrderResponse update(@PathVariable Long id, @Valid @RequestPart("data") WorkOrderRequest request,
                                    @RequestPart(value = "file", required = false) MultipartFile file) {
        return workOrderService.toResponse(workOrderService.update(id, request, file));
    }

    @PostMapping(value = "/{id}/file", consumes = MediaType.MULTIPART_FORM_DATA_VALUE)
    @PreAuthorize("hasAuthority('work_orders.manage') or hasAuthority('bills.manage')")
    public WorkOrderResponse uploadFile(@PathVariable Long id, @RequestPart("file") MultipartFile file) {
        return workOrderService.toResponse(workOrderService.uploadFile(id, file));
    }

    @PostMapping("/{id}/status")
    @PreAuthorize("hasAuthority('work_orders.manage') or hasAuthority('bills.manage')")
    public WorkOrderResponse updateStatus(@PathVariable Long id, @RequestParam String status) {
        return workOrderService.toResponse(workOrderService.updateStatus(id, status));
    }

    @PostMapping("/{id}/delete")
    @PreAuthorize("hasAuthority('work_orders.manage')")
    public Map<String, Object> delete(@PathVariable Long id) {
        workOrderService.delete(id);
        return Map.of("success", true);
    }
}
