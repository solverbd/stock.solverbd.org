package com.solverbd.billchallan.web;

import com.solverbd.billchallan.common.dto.PageResponse;
import com.solverbd.billchallan.supplier.SupplierService;
import com.solverbd.billchallan.supplier.dto.SupplierDtos.SupplierOption;
import com.solverbd.billchallan.supplier.dto.SupplierDtos.SupplierRequest;
import com.solverbd.billchallan.supplier.dto.SupplierDtos.SupplierResponse;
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

import java.util.List;
import java.util.Map;

@RestController
@RequestMapping("/api/suppliers")
public class SupplierApiController {

    private final SupplierService supplierService;

    public SupplierApiController(SupplierService supplierService) {
        this.supplierService = supplierService;
    }

    @GetMapping
    @PreAuthorize("hasAuthority('suppliers.manage') or hasAuthority('products.manage')")
    public PageResponse<SupplierResponse> list(@RequestParam(required = false) String search,
                                               @RequestParam(required = false) Boolean active,
                                               @RequestParam(defaultValue = "0") int page,
                                               @RequestParam(defaultValue = "10") int size) {
        return PageResponse.of(supplierService.search(search, active, PageUtils.pageable(page, size, "name", "asc", "name")),
                supplierService::toResponse);
    }

    @GetMapping("/options")
    public List<SupplierOption> options() {
        return supplierService.options();
    }

    @GetMapping("/{id}")
    @PreAuthorize("hasAuthority('suppliers.manage')")
    public SupplierResponse get(@PathVariable Long id) {
        return supplierService.toResponse(supplierService.get(id));
    }

    @PostMapping
    @PreAuthorize("hasAuthority('suppliers.manage')")
    public ResponseEntity<SupplierResponse> create(@Valid @RequestBody SupplierRequest request) {
        return ResponseEntity.status(HttpStatus.CREATED).body(supplierService.toResponse(supplierService.create(request)));
    }

    @PutMapping("/{id}")
    @PreAuthorize("hasAuthority('suppliers.manage')")
    public SupplierResponse update(@PathVariable Long id, @Valid @RequestBody SupplierRequest request) {
        return supplierService.toResponse(supplierService.update(id, request));
    }

    @PostMapping("/{id}/toggle")
    @PreAuthorize("hasAuthority('suppliers.manage')")
    public Map<String, Object> toggle(@PathVariable Long id) {
        supplierService.toggle(id);
        return Map.of("success", true);
    }
}
