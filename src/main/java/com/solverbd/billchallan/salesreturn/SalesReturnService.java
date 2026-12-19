package com.solverbd.billchallan.salesreturn;

import com.solverbd.billchallan.common.audit.AuditService;
import com.solverbd.billchallan.common.exception.BusinessException;
import com.solverbd.billchallan.common.exception.NotFoundException;
import com.solverbd.billchallan.common.util.Money;
import com.solverbd.billchallan.common.util.SequenceService;
import com.solverbd.billchallan.party.Party;
import com.solverbd.billchallan.party.PartyService;
import com.solverbd.billchallan.product.Product;
import com.solverbd.billchallan.product.ProductRepository;
import com.solverbd.billchallan.product.ProductService;
import com.solverbd.billchallan.sales.Bill;
import com.solverbd.billchallan.sales.BillRepository;
import com.solverbd.billchallan.salesreturn.dto.SalesReturnDtos.SalesReturnItemRequest;
import com.solverbd.billchallan.salesreturn.dto.SalesReturnDtos.SalesReturnItemResponse;
import com.solverbd.billchallan.salesreturn.dto.SalesReturnDtos.SalesReturnRequest;
import com.solverbd.billchallan.salesreturn.dto.SalesReturnDtos.SalesReturnResponse;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;

import java.math.BigDecimal;
import java.time.LocalDate;
import java.util.ArrayList;
import java.util.List;

@Service
public class SalesReturnService {

    private final SalesReturnRepository returnRepository;
    private final SalesReturnItemRepository itemRepository;
    private final PartyService partyService;
    private final BillRepository billRepository;
    private final ProductRepository productRepository;
    private final ProductService productService;
    private final SequenceService sequenceService;
    private final AuditService auditService;

    public SalesReturnService(SalesReturnRepository returnRepository, SalesReturnItemRepository itemRepository,
                              PartyService partyService, BillRepository billRepository,
                              ProductRepository productRepository, ProductService productService,
                              SequenceService sequenceService, AuditService auditService) {
        this.returnRepository = returnRepository;
        this.itemRepository = itemRepository;
        this.partyService = partyService;
        this.billRepository = billRepository;
        this.productRepository = productRepository;
        this.productService = productService;
        this.sequenceService = sequenceService;
        this.auditService = auditService;
    }

    @Transactional(readOnly = true)
    public Page<SalesReturn> search(String search, Long partyId, LocalDate from, LocalDate to, Pageable pageable) {
        return returnRepository.search(blankToNull(search), partyId, from, to, pageable);
    }

    @Transactional(readOnly = true)
    public SalesReturn getDetailed(Long id) {
        return returnRepository.findDetailedById(id).orElseThrow(() -> new NotFoundException("Sales return not found"));
    }

    @Transactional(readOnly = true)
    public List<SalesReturnItem> itemsOf(Long id) {
        List<SalesReturnItem> items = itemRepository.findBySalesReturnId(id);
        for (SalesReturnItem item : items) {
            if (item.getProduct() != null) {
                item.getProduct().getName();
            }
        }
        return items;
    }

    @Transactional
    public SalesReturn create(SalesReturnRequest request) {
        Party party = partyService.get(request.partyId());
        Bill bill = null;
        if (request.billId() != null) {
            bill = billRepository.findWithPartyById(request.billId())
                    .orElseThrow(() -> new BusinessException("VALIDATION_FAILED", "Selected bill no longer exists."));
            if (!bill.getParty().getId().equals(party.getId())) {
                throw new BusinessException("VALIDATION_FAILED", "Selected bill does not belong to the party.");
            }
        }
        SalesReturn salesReturn = new SalesReturn();
        salesReturn.setReturnNo(sequenceService.nextNumber("SR"));
        salesReturn.setBill(bill);
        salesReturn.setParty(party);
        salesReturn.setReturnDate(request.returnDate() == null ? LocalDate.now() : request.returnDate());
        salesReturn.setReason(trim(request.reason()));
        salesReturn.setRefundMethod(request.refundMethod() == null ? "CREDIT_NOTE" : request.refundMethod());

        BigDecimal subtotal = BigDecimal.ZERO;
        int order = 0;
        List<SalesReturnItem> items = new ArrayList<>();
        for (SalesReturnItemRequest req : request.items()) {
            Product product = productRepository.findById(req.productId())
                    .orElseThrow(() -> new BusinessException("VALIDATION_FAILED", "Selected product no longer exists."));
            BigDecimal lineTotal = Money.scale(req.quantity().multiply(req.unitPrice()));
            SalesReturnItem item = new SalesReturnItem();
            item.setSalesReturn(salesReturn);
            item.setProduct(product);
            item.setDescription(req.description() == null || req.description().isBlank() ? product.getName() : req.description().trim());
            item.setUnit(req.unit() == null || req.unit().isBlank() ? product.getUnit() : req.unit().trim());
            item.setQuantity(Money.scale(req.quantity()));
            item.setUnitPrice(Money.scale(req.unitPrice()));
            item.setLineTotal(lineTotal);
            items.add(item);
            subtotal = subtotal.add(lineTotal);
            order++;
        }
        salesReturn.setSubtotal(Money.scale(subtotal));
        salesReturn.setTotalAmount(Money.scale(subtotal));
        salesReturn.setItems(new ArrayList<>(items));
        SalesReturn saved = returnRepository.save(salesReturn);

        for (SalesReturnItem item : items) {
            Product product = item.getProduct();
            product.setStockQty(Money.scale(Money.nz(product.getStockQty()).add(item.getQuantity())));
            productRepository.save(product);
            productService.recordMovement(product, "SALES_RETURN", item.getQuantity(), product.getPurchasePrice(),
                    "SALES_RETURN", saved.getReturnNo(), saved.getReturnDate(), "Returned via " + saved.getReturnNo());
        }
        auditService.record("SALES_RETURN", saved.getId(), saved.getReturnNo(), "CREATED", "Sales return created");
        return saved;
    }

    @Transactional
    public void cancel(Long id) {
        SalesReturn salesReturn = getDetailed(id);
        for (SalesReturnItem item : itemRepository.findBySalesReturnId(salesReturn.getId())) {
            Product product = item.getProduct();
            BigDecimal newStock = Money.nz(product.getStockQty()).subtract(item.getQuantity());
            if (newStock.signum() < 0) {
                throw new BusinessException("BUSINESS_RULE_VIOLATION",
                        "Cannot cancel: stock of " + product.getName() + " has already been used.");
            }
            product.setStockQty(Money.scale(newStock));
            productRepository.save(product);
            productService.recordMovement(product, "SALES_RETURN_CANCEL", item.getQuantity().negate(), product.getPurchasePrice(),
                    "SALES_RETURN", salesReturn.getReturnNo(), LocalDate.now(), "Return cancelled");
        }
        salesReturn.setIsActive(false);
        returnRepository.save(salesReturn);
        auditService.record("SALES_RETURN", salesReturn.getId(), salesReturn.getReturnNo(), "CANCELLED", "Sales return cancelled");
    }

    @Transactional(readOnly = true)
    public SalesReturnResponse returnResponse(Long id) {
        return toResponse(getDetailed(id), itemsOf(id));
    }

    public SalesReturnResponse toResponse(SalesReturn r, List<SalesReturnItem> items) {
        List<SalesReturnItemResponse> itemResponses = items.stream()
                .map(i -> new SalesReturnItemResponse(i.getId(), i.getProduct().getId(), i.getProduct().getName(),
                        i.getDescription(), i.getUnit(), Money.scale(i.getQuantity()), Money.scale(i.getUnitPrice()),
                        Money.scale(i.getLineTotal())))
                .toList();
        return new SalesReturnResponse(r.getId(), r.getUuid(), r.getReturnNo(), r.getReturnDate(),
                r.getBill() == null ? null : r.getBill().getId(), r.getBill() == null ? null : r.getBill().getBillNo(),
                r.getParty().getId(), r.getParty().getName(), r.getReason(), Money.scale(r.getSubtotal()),
                Money.scale(r.getTotalAmount()), r.getRefundMethod(), itemResponses);
    }

    private String trim(String v) { return v == null ? null : v.trim(); }
    private String blankToNull(String v) { return v == null || v.isBlank() ? null : v.trim(); }
}
