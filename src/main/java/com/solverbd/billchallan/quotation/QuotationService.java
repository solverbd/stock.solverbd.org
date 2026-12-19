package com.solverbd.billchallan.quotation;

import com.solverbd.billchallan.common.exception.BusinessException;
import com.solverbd.billchallan.common.exception.NotFoundException;
import com.solverbd.billchallan.common.util.Money;
import com.solverbd.billchallan.common.util.SequenceService;
import com.solverbd.billchallan.common.util.TotalsCalculator;
import com.solverbd.billchallan.party.Party;
import com.solverbd.billchallan.party.PartyService;
import com.solverbd.billchallan.product.Product;
import com.solverbd.billchallan.product.ProductRepository;
import com.solverbd.billchallan.quotation.dto.QuotationDtos.QuotationItemRequest;
import com.solverbd.billchallan.quotation.dto.QuotationDtos.QuotationItemResponse;
import com.solverbd.billchallan.quotation.dto.QuotationDtos.QuotationRequest;
import com.solverbd.billchallan.quotation.dto.QuotationDtos.QuotationResponse;
import com.solverbd.billchallan.quotation.dto.QuotationDtos.StatusRequest;
import com.solverbd.billchallan.security.CurrentUser;
import com.solverbd.billchallan.settings.SignatureAuthority;
import com.solverbd.billchallan.settings.SignatureAuthorityRepository;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;

import java.math.BigDecimal;
import java.time.LocalDate;
import java.util.ArrayList;
import java.util.List;

@Service
public class QuotationService {

    private final QuotationRepository quotationRepository;
    private final QuotationItemRepository itemRepository;
    private final PartyService partyService;
    private final ProductRepository productRepository;
    private final SignatureAuthorityRepository authorityRepository;
    private final SequenceService sequenceService;
    private final CurrentUser currentUser;

    public QuotationService(QuotationRepository quotationRepository, QuotationItemRepository itemRepository,
                            PartyService partyService, ProductRepository productRepository,
                            SignatureAuthorityRepository authorityRepository, SequenceService sequenceService,
                            CurrentUser currentUser) {
        this.quotationRepository = quotationRepository;
        this.itemRepository = itemRepository;
        this.partyService = partyService;
        this.productRepository = productRepository;
        this.authorityRepository = authorityRepository;
        this.sequenceService = sequenceService;
        this.currentUser = currentUser;
    }

    @Transactional(readOnly = true)
    public Page<Quotation> search(String search, Long partyId, String status, LocalDate from, LocalDate to, Pageable pageable) {
        return quotationRepository.search(blankToNull(search), partyId, blankToNull(status), from, to, pageable);
    }

    @Transactional(readOnly = true)
    public Quotation getDetailed(Long id) {
        return quotationRepository.findDetailedById(id).orElseThrow(() -> new NotFoundException("Quotation not found"));
    }

    @Transactional(readOnly = true)
    public List<QuotationItem> itemsOf(Long id) {
        return itemRepository.findByQuotationIdOrderBySortOrderAsc(id);
    }

    @Transactional
    public Quotation create(QuotationRequest request) {
        Quotation q = new Quotation();
        q.setQuotationNo(sequenceService.nextNumber("QTN"));
        q.setPreparedById(currentUser.id());
        apply(q, request);
        q.setStatus("DRAFT");
        return quotationRepository.save(q);
    }

    @Transactional
    public Quotation update(Long id, QuotationRequest request) {
        Quotation q = getDetailed(id);
        ensureEditable(q);
        apply(q, request);
        return quotationRepository.save(q);
    }

    @Transactional
    public Quotation updateStatus(Long id, StatusRequest request) {
        Quotation q = getDetailed(id);
        q.setStatus(request.status());
        return quotationRepository.save(q);
    }

    @Transactional
    public void delete(Long id) {
        Quotation q = getDetailed(id);
        q.setIsActive(false);
        quotationRepository.save(q);
    }

    private void ensureEditable(Quotation q) {
        if ("ACCEPTED".equals(q.getStatus())) {
            throw new BusinessException("BUSINESS_RULE_VIOLATION", "An accepted quotation cannot be edited.");
        }
    }

    private void apply(Quotation q, QuotationRequest r) {
        Party party = partyService.get(r.partyId());
        q.setParty(party);
        q.setQuotationDate(r.quotationDate() == null ? LocalDate.now() : r.quotationDate());
        q.setValidUntil(r.validUntil());
        q.setSubject(trim(r.subject()));
        String vatType = r.vatType() == null ? "NONE" : r.vatType();
        BigDecimal vatPercent = Money.nz(r.vatPercent());
        BigDecimal subtotal = BigDecimal.ZERO;
        BigDecimal totalDiscount = BigDecimal.ZERO;
        List<TotalsCalculator.LineInput> inputs = new ArrayList<>();
        for (QuotationItemRequest item : r.items()) {
            inputs.add(new TotalsCalculator.LineInput(item.quantity(), item.unitPrice(), item.discount()));
        }
        TotalsCalculator.Totals totals = TotalsCalculator.calculate(inputs, vatType, vatPercent, BigDecimal.ZERO);
        q.setVatType(vatType);
        q.setVatPercent(Money.scale(vatPercent));
        q.setSubtotal(totals.subtotal());
        q.setDiscount(totals.discount());
        q.setVatAmount(totals.vatAmount());
        q.setTotalAmount(totals.totalAmount());
        q.setNotes(trim(r.notes()));
        q.setAuthorizedBy(resolveAuthority(r.authorizedById()));

        List<QuotationItem> newItems = new ArrayList<>();
        int order = 0;
        for (QuotationItemRequest itemReq : r.items()) {
            TotalsCalculator.LineResult line = totals.lines().get(order);
            QuotationItem item = new QuotationItem();
            item.setQuotation(q);
            item.setProduct(resolveProduct(itemReq.productId()));
            item.setDescription(itemReq.description().trim());
            item.setUnit(trim(itemReq.unit()));
            item.setQuantity(line.quantity());
            item.setUnitPrice(line.unitPrice());
            item.setDiscount(line.discount());
            item.setLineTotal(line.lineTotal());
            item.setSortOrder(order++);
            newItems.add(item);
        }
        if (q.getItems() == null) {
            q.setItems(new ArrayList<>());
        } else {
            q.getItems().clear();
        }
        q.getItems().addAll(newItems);
    }

    private Product resolveProduct(Long productId) {
        if (productId == null) {
            return null;
        }
        return productRepository.findById(productId)
                .orElseThrow(() -> new BusinessException("VALIDATION_FAILED", "Selected product no longer exists."));
    }

    private SignatureAuthority resolveAuthority(Long id) {
        if (id == null) {
            return null;
        }
        return authorityRepository.findById(id)
                .orElseThrow(() -> new BusinessException("VALIDATION_FAILED", "Selected authorizer no longer exists."));
    }

    @Transactional(readOnly = true)
    public QuotationResponse quotationResponse(Long id) {
        return toResponse(getDetailed(id), itemsOf(id));
    }

    public QuotationResponse toResponse(Quotation q, List<QuotationItem> items) {
        SignatureAuthority a = q.getAuthorizedBy();
        List<QuotationItemResponse> itemResponses = items.stream()
                .map(i -> new QuotationItemResponse(i.getId(), i.getProduct() == null ? null : i.getProduct().getId(),
                        i.getDescription(), i.getUnit(), Money.scale(i.getQuantity()), Money.scale(i.getUnitPrice()),
                        Money.scale(i.getDiscount()), Money.scale(i.getLineTotal())))
                .toList();
        return new QuotationResponse(q.getId(), q.getUuid(), q.getQuotationNo(), q.getQuotationDate(),
                q.getParty().getId(), q.getParty().getName(), q.getValidUntil(), q.getStatus(), q.getSubject(),
                q.getVatType(), Money.scale(q.getVatPercent()), Money.scale(q.getSubtotal()), Money.scale(q.getDiscount()),
                Money.scale(q.getVatAmount()), Money.scale(q.getTotalAmount()), q.getNotes(),
                a == null ? null : a.getId(), a == null ? null : a.getName(),
                a == null ? null : a.getDesignation(), a == null ? null : a.getSignaturePath(), itemResponses);
    }

    private String trim(String v) { return v == null ? null : v.trim(); }
    private String blankToNull(String v) { return v == null || v.isBlank() ? null : v.trim(); }
}
