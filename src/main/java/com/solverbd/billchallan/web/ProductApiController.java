package com.solverbd.billchallan.web;

import com.solverbd.billchallan.common.dto.PageResponse;
import com.solverbd.billchallan.product.ProductService;
import com.solverbd.billchallan.product.dto.ProductDtos.ProductOption;
import com.solverbd.billchallan.product.dto.ProductDtos.ProductRequest;
import com.solverbd.billchallan.product.dto.ProductDtos.ProductResponse;
import com.solverbd.billchallan.product.dto.ProductDtos.StockAdjustmentRequest;
import com.solverbd.billchallan.product.dto.ProductDtos.StockMovementResponse;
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
@RequestMapping("/api/products")
public class ProductApiController {

    private final ProductService productService;

    public ProductApiController(ProductService productService) {
        this.productService = productService;
    }

    @GetMapping
    @PreAuthorize("hasAuthority('products.manage') or hasAuthority('bills.manage') or hasAuthority('quotations.manage') or hasAuthority('sales_returns.manage') or hasAuthority('reports.view')")
    public PageResponse<ProductResponse> list(@RequestParam(required = false) String search,
                                              @RequestParam(required = false) String category,
                                              @RequestParam(required = false) Boolean active,
                                              @RequestParam(defaultValue = "0") int page,
                                              @RequestParam(defaultValue = "10") int size) {
        return PageResponse.of(productService.search(search, category, active, PageUtils.pageable(page, size, "name", "asc", "name")),
                productService::toResponse);
    }

    @GetMapping("/options")
    public List<ProductOption> options() {
        return productService.options();
    }

    @GetMapping("/categories")
    public List<String> categories() {
        return productService.categories();
    }

    @GetMapping("/low-stock")
    public List<ProductResponse> lowStock() {
        return productService.lowStock().stream().map(productService::toResponse).toList();
    }

    @GetMapping("/{id}")
    @PreAuthorize("hasAuthority('products.manage') or hasAuthority('bills.manage') or hasAuthority('quotations.manage')")
    public ProductResponse get(@PathVariable Long id) {
        return productService.toResponse(productService.get(id));
    }

    @PostMapping
    @PreAuthorize("hasAuthority('products.manage')")
    public ResponseEntity<ProductResponse> create(@Valid @RequestBody ProductRequest request) {
        return ResponseEntity.status(HttpStatus.CREATED).body(productService.toResponse(productService.create(request)));
    }

    @PutMapping("/{id}")
    @PreAuthorize("hasAuthority('products.manage')")
    public ProductResponse update(@PathVariable Long id, @Valid @RequestBody ProductRequest request) {
        return productService.toResponse(productService.update(id, request));
    }

    @PostMapping("/{id}/toggle")
    @PreAuthorize("hasAuthority('products.manage')")
    public Map<String, Object> toggle(@PathVariable Long id) {
        productService.toggle(id);
        return Map.of("success", true);
    }

    @PostMapping("/stock-adjustments")
    @PreAuthorize("hasAuthority('products.manage')")
    public StockMovementResponse adjustStock(@Valid @RequestBody StockAdjustmentRequest request) {
        return productService.toMovementResponse(productService.adjustStock(request));
    }

    @GetMapping("/stock-movements")
    public PageResponse<StockMovementResponse> movements(@RequestParam(required = false) Long productId,
                                                         @RequestParam(required = false) LocalDate from,
                                                         @RequestParam(required = false) LocalDate to,
                                                         @RequestParam(defaultValue = "0") int page,
                                                         @RequestParam(defaultValue = "15") int size) {
        return PageResponse.of(productService.movements(productId, from, to, PageUtils.pageable(page, size, "id", "desc", "id")),
                productService::toMovementResponse);
    }
}
