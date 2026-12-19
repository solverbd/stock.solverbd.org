package com.solverbd.billchallan.product;

import com.solverbd.billchallan.common.audit.AuditService;
import com.solverbd.billchallan.common.exception.BusinessException;
import com.solverbd.billchallan.common.exception.NotFoundException;
import com.solverbd.billchallan.common.util.Money;
import com.solverbd.billchallan.common.util.SequenceService;
import com.solverbd.billchallan.product.dto.ProductDtos.ProductOption;
import com.solverbd.billchallan.product.dto.ProductDtos.ProductRequest;
import com.solverbd.billchallan.product.dto.ProductDtos.ProductResponse;
import com.solverbd.billchallan.product.dto.ProductDtos.StockAdjustmentRequest;
import com.solverbd.billchallan.product.dto.ProductDtos.StockMovementResponse;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;

import java.math.BigDecimal;
import java.time.LocalDate;
import java.util.List;

@Service
public class ProductService {

    private final ProductRepository productRepository;
    private final StockMovementRepository movementRepository;
    private final SequenceService sequenceService;
    private final AuditService auditService;

    public ProductService(ProductRepository productRepository, StockMovementRepository movementRepository,
                          SequenceService sequenceService, AuditService auditService) {
        this.productRepository = productRepository;
        this.movementRepository = movementRepository;
        this.sequenceService = sequenceService;
        this.auditService = auditService;
    }

    @Transactional(readOnly = true)
    public Page<Product> search(String search, String category, Boolean active, Pageable pageable) {
        return productRepository.search(blankToNull(search), blankToNull(category), active, pageable);
    }

    @Transactional(readOnly = true)
    public Product get(Long id) {
        return productRepository.findById(id).orElseThrow(() -> new NotFoundException("Product not found"));
    }

    @Transactional(readOnly = true)
    public List<ProductOption> options() {
        return productRepository.findAllByIsActiveTrueOrderByNameAsc().stream()
                .map(p -> new ProductOption(p.getId(), p.getName(), p.getCode(), p.getUnit(),
                        Money.scale(p.getSalePrice()), p.getStockQty()))
                .toList();
    }

    @Transactional(readOnly = true)
    public List<String> categories() {
        return productRepository.findDistinctCategories();
    }

    @Transactional(readOnly = true)
    public List<Product> lowStock() {
        return productRepository.findLowStock();
    }

    @Transactional
    public Product create(ProductRequest request) {
        if (productRepository.existsByCodeIgnoreCase(request.code().trim())) {
            throw new BusinessException("VALIDATION_FAILED", "Product code is already in use.");
        }
        Product product = new Product();
        apply(product, request);
        Product saved = productRepository.save(product);
        if (request.stockQty().signum() > 0) {
            recordMovement(saved, "OPENING", request.stockQty(), request.purchasePrice(), "OPENING",
                    "STK-" + saved.getCode(), LocalDate.now(), "Opening stock");
        }
        return saved;
    }

    @Transactional
    public Product update(Long id, ProductRequest request) {
        Product product = get(id);
        if (productRepository.existsByCodeIgnoreCaseAndIdNot(request.code().trim(), id)) {
            throw new BusinessException("VALIDATION_FAILED", "Product code is already in use.");
        }
        if (request.stockQty().compareTo(Money.nz(product.getStockQty())) != 0) {
            throw new BusinessException("BUSINESS_RULE_VIOLATION",
                    "Stock quantity cannot be edited directly. Use the stock adjustment action.");
        }
        apply(product, request);
        return productRepository.save(product);
    }

    @Transactional
    public void toggle(Long id) {
        Product product = get(id);
        product.setIsActive(!Boolean.TRUE.equals(product.getIsActive()));
        productRepository.save(product);
    }

    @Transactional
    public StockMovement adjustStock(StockAdjustmentRequest request) {
        Product product = get(request.productId());
        if (request.quantity() == null || request.quantity().signum() == 0) {
            throw new BusinessException("VALIDATION_FAILED", "Adjustment quantity must not be zero.");
        }
        String type = request.movementType() == null ? "" : request.movementType().toUpperCase();
        if (!type.equals("IN") && !type.equals("OUT") && !type.equals("ADJUST")) {
            throw new BusinessException("VALIDATION_FAILED", "Movement type must be IN, OUT or ADJUST.");
        }
        BigDecimal current = Money.nz(product.getStockQty());
        BigDecimal delta;
        if (type.equals("OUT")) {
            delta = request.quantity().negate();
            if (request.quantity().signum() < 0) throw new BusinessException("VALIDATION_FAILED", "Quantity must be positive.");
        } else if (type.equals("ADJUST")) {
            delta = request.quantity().subtract(current);
        } else {
            if (request.quantity().signum() < 0) throw new BusinessException("VALIDATION_FAILED", "Quantity must be positive.");
            delta = request.quantity();
        }
        BigDecimal newStock = current.add(delta);
        if (newStock.signum() < 0) {
            throw new BusinessException("BUSINESS_RULE_VIOLATION", "Stock cannot go below zero. Available stock: " + product.getStockQty());
        }
        product.setStockQty(newStock);
        productRepository.save(product);
        LocalDate date = request.movementDate() == null ? LocalDate.now() : request.movementDate();
        return recordMovement(product, type, delta, request.unitCost() == null ? product.getPurchasePrice() : request.unitCost(),
                "ADJUSTMENT", sequenceService.nextNumber("ADJ"), date, request.note());
    }

    public StockMovement recordMovement(Product product, String movementType, BigDecimal signedQuantity,
                                        BigDecimal unitCost, String referenceType, String referenceNo,
                                        LocalDate date, String note) {
        StockMovement m = new StockMovement();
        m.setProduct(product);
        m.setMovementType(movementType);
        m.setQuantity(signedQuantity);
        m.setUnitCost(Money.nz(unitCost));
        m.setReferenceType(referenceType);
        m.setReferenceNo(referenceNo);
        m.setMovementDate(date);
        m.setNote(note);
        return movementRepository.save(m);
    }

    @Transactional(readOnly = true)
    public Page<StockMovement> movements(Long productId, LocalDate from, LocalDate to, Pageable pageable) {
        Page<StockMovement> page = movementRepository.search(productId, from, to, pageable);
        for (StockMovement m : page.getContent()) {
            if (m.getProduct() != null) {
                m.getProduct().getName();
                m.getProduct().getCode();
            }
        }
        return page;
    }

    public ProductResponse toResponse(Product p) {
        boolean low = Money.nz(p.getReorderLevel()).signum() > 0
                && Money.nz(p.getStockQty()).compareTo(p.getReorderLevel()) <= 0;
        return new ProductResponse(p.getId(), p.getUuid(), p.getCode(), p.getName(), p.getCategory(), p.getBrand(),
                p.getUnit(), p.getDescription(), Money.scale(p.getPurchasePrice()), Money.scale(p.getSalePrice()),
                Money.scale(p.getStockQty()), Money.scale(p.getReorderLevel()), Boolean.TRUE.equals(p.getIsActive()), low);
    }

    public StockMovementResponse toMovementResponse(StockMovement m) {
        return new StockMovementResponse(m.getId(), m.getProduct().getId(), m.getProduct().getName(), m.getProduct().getCode(),
                m.getMovementType(), Money.scale(m.getQuantity()), Money.scale(m.getUnitCost()), m.getReferenceType(),
                m.getReferenceNo(), m.getMovementDate(), m.getNote(), m.getCreatedBy(), m.getCreatedAt());
    }

    private void apply(Product p, ProductRequest r) {
        p.setCode(r.code().trim().toUpperCase());
        p.setName(r.name().trim());
        p.setCategory(trim(r.category()));
        p.setBrand(trim(r.brand()));
        p.setUnit(r.unit().trim());
        p.setDescription(trim(r.description()));
        p.setPurchasePrice(Money.scale(r.purchasePrice()));
        p.setSalePrice(Money.scale(r.salePrice()));
        p.setStockQty(Money.scale(r.stockQty()));
        p.setReorderLevel(Money.scale(r.reorderLevel()));
        p.setIsActive(r.active());
    }

    private String trim(String v) { return v == null ? null : v.trim(); }
    private String blankToNull(String v) { return v == null || v.isBlank() ? null : v.trim(); }
}
