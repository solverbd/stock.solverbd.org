package com.solverbd.billchallan.sales;

import com.solverbd.billchallan.common.audit.AuditService;
import com.solverbd.billchallan.common.exception.BusinessException;
import com.solverbd.billchallan.common.exception.NotFoundException;
import com.solverbd.billchallan.common.util.Money;
import com.solverbd.billchallan.common.util.SequenceService;
import com.solverbd.billchallan.common.util.TotalsCalculator;
import com.solverbd.billchallan.party.Party;
import com.solverbd.billchallan.party.PartyService;
import com.solverbd.billchallan.product.Product;
import com.solverbd.billchallan.product.ProductRepository;
import com.solverbd.billchallan.product.ProductService;
import com.solverbd.billchallan.quotation.Quotation;
import com.solverbd.billchallan.quotation.QuotationRepository;
import com.solverbd.billchallan.sales.dto.SalesDtos.BillItemRequest;
import com.solverbd.billchallan.sales.dto.SalesDtos.BillItemResponse;
import com.solverbd.billchallan.sales.dto.SalesDtos.BillRequest;
import com.solverbd.billchallan.sales.dto.SalesDtos.BillResponse;
import com.solverbd.billchallan.sales.dto.SalesDtos.ChallanItemResponse;
import com.solverbd.billchallan.sales.dto.SalesDtos.ChallanRequest;
import com.solverbd.billchallan.sales.dto.SalesDtos.ChallanResponse;
import com.solverbd.billchallan.sales.dto.SalesDtos.ChallanSummary;
import com.solverbd.billchallan.security.CurrentUser;
import com.solverbd.billchallan.settings.SignatureAuthority;
import com.solverbd.billchallan.settings.SignatureAuthorityRepository;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;
import org.springframework.web.multipart.MultipartFile;

import java.math.BigDecimal;
import java.time.LocalDate;
import java.util.ArrayList;
import java.util.List;

@Service
public class BillService {

    private final BillRepository billRepository;
    private final BillItemRepository billItemRepository;
    private final WorkOrderRepository workOrderRepository;
    private final WorkOrderService workOrderService;
    private final ChallanRepository challanRepository;
    private final ChallanItemRepository challanItemRepository;
    private final PartyService partyService;
    private final ProductRepository productRepository;
    private final ProductService productService;
    private final QuotationRepository quotationRepository;
    private final SignatureAuthorityRepository authorityRepository;
    private final SequenceService sequenceService;
    private final AuditService auditService;
    private final CurrentUser currentUser;

    public BillService(BillRepository billRepository, BillItemRepository billItemRepository,
                       WorkOrderRepository workOrderRepository, WorkOrderService workOrderService,
                       ChallanRepository challanRepository, ChallanItemRepository challanItemRepository,
                       PartyService partyService, ProductRepository productRepository, ProductService productService,
                       QuotationRepository quotationRepository, SignatureAuthorityRepository authorityRepository,
                       SequenceService sequenceService, AuditService auditService, CurrentUser currentUser) {
        this.billRepository = billRepository;
        this.billItemRepository = billItemRepository;
        this.workOrderRepository = workOrderRepository;
        this.workOrderService = workOrderService;
        this.challanRepository = challanRepository;
        this.challanItemRepository = challanItemRepository;
        this.partyService = partyService;
        this.productRepository = productRepository;
        this.productService = productService;
        this.quotationRepository = quotationRepository;
        this.authorityRepository = authorityRepository;
        this.sequenceService = sequenceService;
        this.auditService = auditService;
        this.currentUser = currentUser;
    }

    @Transactional(readOnly = true)
    public Page<Bill> search(String search, Long partyId, String status, LocalDate from, LocalDate to, Pageable pageable) {
        return billRepository.search(blankToNull(search), partyId, blankToNull(status), from, to, pageable);
    }

    @Transactional(readOnly = true)
    public Bill getDetailed(Long id) {
        return billRepository.findDetailedById(id).orElseThrow(() -> new NotFoundException("Bill not found"));
    }

    @Transactional(readOnly = true)
    public List<BillItem> itemsOf(Long id) {
        return billItemRepository.findByBillIdOrderBySortOrderAsc(id);
    }

    @Transactional(readOnly = true)
    public List<Challan> challansOf(Long billId) {
        return challanRepository.findByBillId(billId);
    }

    @Transactional
    public Bill create(BillRequest request, MultipartFile workOrderFile) {
        Party party = partyService.get(request.partyId());
        TotalsCalculator.Totals totals = calculateTotals(request);
        WorkOrder workOrder = resolveWorkOrderForCreate(request, party, workOrderFile);
        Quotation quotation = resolveQuotation(request.quotationId(), party);

        Bill bill = new Bill();
        bill.setBillNo(sequenceService.nextNumber("BILL"));
        bill.setPreparedById(currentUser.id());
        applyFields(bill, request, party, totals, quotation, workOrder, BigDecimal.ZERO);
        bill.setPaidAmount(BigDecimal.ZERO.setScale(2));
        bill.setDueAmount(totals.totalAmount());
        bill.setStatus(totals.totalAmount().signum() == 0 ? "PAID" : "UNPAID");
        bill.setLocked(false);

        List<BillItem> items = buildItems(bill, request.items(), totals);
        bill.setItems(new ArrayList<>(items));
        Bill saved = billRepository.save(bill);

        deductStock(saved, items);
        createChallanFor(saved, items);
        if (workOrder != null && workOrder.getStatus().equals("OPEN")) {
            workOrder.setStatus("COMPLETED");
            workOrderRepository.save(workOrder);
        }
        auditService.record("BILL", saved.getId(), saved.getBillNo(), "CREATED", "Bill created with auto challan");
        return saved;
    }

    /** Adds product names eagerly so DTO mapping works outside an open session. */
    @Transactional(readOnly = true)
    public List<BillItem> itemsOfWithProduct(Long billId) {
        List<BillItem> items = billItemRepository.findByBillIdOrderBySortOrderAsc(billId);
        for (BillItem item : items) {
            if (item.getProduct() != null) {
                item.getProduct().getName();
            }
        }
        return items;
    }

    @Transactional
    public Bill update(Long id, BillRequest request, MultipartFile workOrderFile) {
        Bill bill = getDetailed(id);
        if (bill.isLocked()) {
            throw new BusinessException("BILL_LOCKED", "This bill is locked. Unlock it before making changes.");
        }
        Party party = partyService.get(request.partyId());
        TotalsCalculator.Totals totals = calculateTotals(request);
        WorkOrder workOrder = bill.getWorkOrder();
        if (request.workOrderId() != null) {
            workOrder = workOrderRepository.findDetailedById(request.workOrderId())
                    .orElseThrow(() -> new BusinessException("VALIDATION_FAILED", "Selected work order no longer exists."));
        } else if (workOrderFile != null && !workOrderFile.isEmpty()) {
            workOrder = workOrderService.createFromBill(party, request.workOrderTitle(), request.workOrderDescription(),
                    resolveAuthority(request.authorizedById()), workOrderFile);
        }
        Quotation quotation = resolveQuotation(request.quotationId(), party);

        restoreStock(bill, itemsOf(bill.getId()));

        applyFields(bill, request, party, totals, quotation, workOrder, Money.nz(bill.getPaidAmount()));
        bill.setDueAmount(Money.scale(totals.totalAmount().subtract(Money.nz(bill.getPaidAmount()))));
        bill.setStatus(deriveStatus(totals.totalAmount(), bill.getPaidAmount()));

        List<BillItem> newItems = buildItems(bill, request.items(), totals);
        bill.getItems().clear();
        bill.getItems().addAll(newItems);
        Bill saved = billRepository.save(bill);
        saved.getItems().forEach(i -> i.setBill(saved));

        deductStock(saved, newItems);
        syncChallanItems(saved, newItems);
        auditService.record("BILL", saved.getId(), saved.getBillNo(), "UPDATED", "Bill updated");
        return saved;
    }

    @Transactional
    public Bill lock(Long id) {
        Bill bill = getDetailed(id);
        bill.setLocked(true);
        Bill saved = billRepository.save(bill);
        auditService.record("BILL", saved.getId(), saved.getBillNo(), "LOCKED", "Bill locked");
        return saved;
    }

    @Transactional
    public Bill unlock(Long id) {
        Bill bill = getDetailed(id);
        bill.setLocked(false);
        Bill saved = billRepository.save(bill);
        auditService.record("BILL", saved.getId(), saved.getBillNo(), "UNLOCKED", "Bill unlocked");
        return saved;
    }

    @Transactional
    public void cancel(Long id) {
        Bill bill = getDetailed(id);
        if (bill.isLocked()) {
            throw new BusinessException("BILL_LOCKED", "This bill is locked. Unlock it before cancelling.");
        }
        if (Money.nz(bill.getPaidAmount()).signum() > 0) {
            throw new BusinessException("BUSINESS_RULE_VIOLATION", "A bill with received payments cannot be cancelled.");
        }
        restoreStock(bill, itemsOf(bill.getId()));
        bill.setIsActive(false);
        bill.setStatus("CANCELLED");
        bill.setDueAmount(BigDecimal.ZERO.setScale(2));
        billRepository.save(bill);
        for (Challan challan : challanRepository.findByBillId(bill.getId())) {
            challan.setStatus("CANCELLED");
            challanRepository.save(challan);
        }
        auditService.record("BILL", bill.getId(), bill.getBillNo(), "CANCELLED", "Bill cancelled and stock restored");
    }

    // ---------- Challan ----------

    @Transactional(readOnly = true)
    public Page<Challan> searchChallans(String search, Long partyId, LocalDate from, LocalDate to, Pageable pageable) {
        return challanRepository.search(blankToNull(search), partyId, from, to, pageable);
    }

    @Transactional(readOnly = true)
    public Challan getChallan(Long id) {
        return challanRepository.findDetailedById(id).orElseThrow(() -> new NotFoundException("Challan not found"));
    }

    @Transactional(readOnly = true)
    public List<ChallanItem> challanItems(Long challanId) {
        return challanItemRepository.findByChallanIdOrderBySortOrderAsc(challanId);
    }

    @Transactional
    public Challan updateChallan(Long id, ChallanRequest request) {
        Challan challan = getChallan(id);
        if (request.challanDate() != null) {
            challan.setChallanDate(request.challanDate());
        }
        challan.setDeliveryNote(trim(request.deliveryNote()));
        challan.setReceivedBy(trim(request.receivedBy()));
        return challanRepository.save(challan);
    }

    private void createChallanFor(Bill bill, List<BillItem> items) {
        Challan challan = new Challan();
        challan.setChallanNo(sequenceService.nextNumber("CHN"));
        challan.setChallanDate(bill.getBillDate());
        challan.setBill(bill);
        challan.setParty(bill.getParty());
        challan.setStatus("DELIVERED");
        int order = 0;
        for (BillItem item : items) {
            ChallanItem ci = new ChallanItem();
            ci.setChallan(challan);
            ci.setProduct(item.getProduct());
            ci.setDescription(item.getDescription());
            ci.setUnit(item.getUnit());
            ci.setQuantity(item.getQuantity());
            ci.setSortOrder(order++);
            challan.addItem(ci);
        }
        challanRepository.save(challan);
    }

    private void syncChallanItems(Bill bill, List<BillItem> items) {
        List<Challan> challans = challanRepository.findByBillId(bill.getId());
        if (challans.isEmpty()) {
            createChallanFor(bill, items);
            return;
        }
        Challan challan = challans.get(0);
        List<ChallanItem> existing = challanItemRepository.findByChallanIdOrderBySortOrderAsc(challan.getId());
        challanItemRepository.deleteAll(existing);
        challan.getItems().clear();
        int order = 0;
        for (BillItem item : items) {
            ChallanItem ci = new ChallanItem();
            ci.setChallan(challan);
            ci.setProduct(item.getProduct());
            ci.setDescription(item.getDescription());
            ci.setUnit(item.getUnit());
            ci.setQuantity(item.getQuantity());
            ci.setSortOrder(order++);
            challan.addItem(ci);
        }
        challanRepository.save(challan);
    }

    // ---------- Helpers ----------

    private TotalsCalculator.Totals calculateTotals(BillRequest request) {
        List<TotalsCalculator.LineInput> inputs = new ArrayList<>();
        for (BillItemRequest item : request.items()) {
            inputs.add(new TotalsCalculator.LineInput(item.quantity(), item.unitPrice(), item.discount()));
        }
        return TotalsCalculator.calculate(inputs, request.vatType() == null ? "NONE" : request.vatType(),
                Money.nz(request.vatPercent()), Money.nz(request.aitPercent()));
    }

    private void applyFields(Bill bill, BillRequest request, Party party, TotalsCalculator.Totals totals,
                             Quotation quotation, WorkOrder workOrder, BigDecimal paidAmount) {
        bill.setBillDate(request.billDate() == null ? LocalDate.now() : request.billDate());
        bill.setParty(party);
        bill.setQuotation(quotation);
        bill.setWorkOrder(workOrder);
        bill.setBillType(request.billType() == null ? "GENERAL" : request.billType());
        bill.setVatType(request.vatType() == null ? "NONE" : request.vatType());
        bill.setVatPercent(Money.scale(Money.nz(request.vatPercent())));
        bill.setAitPercent(Money.scale(Money.nz(request.aitPercent())));
        bill.setSubtotal(totals.subtotal());
        bill.setDiscount(totals.discount());
        bill.setVatAmount(totals.vatAmount());
        bill.setAitAmount(totals.aitAmount());
        bill.setTotalAmount(totals.totalAmount());
        bill.setPaidAmount(Money.scale(paidAmount));
        bill.setNotes(trim(request.notes()));
        bill.setAuthorizedBy(resolveAuthority(request.authorizedById()));
    }

    private WorkOrder resolveWorkOrderForCreate(BillRequest request, Party party, MultipartFile file) {
        if (request.workOrderId() != null) {
            WorkOrder wo = workOrderRepository.findDetailedById(request.workOrderId())
                    .orElseThrow(() -> new BusinessException("VALIDATION_FAILED", "Selected work order no longer exists."));
            if (!wo.getParty().getId().equals(party.getId())) {
                throw new BusinessException("VALIDATION_FAILED", "Selected work order belongs to a different party.");
            }
            return wo;
        }
        if (file != null && !file.isEmpty()) {
            return workOrderService.createFromBill(party, request.workOrderTitle(), request.workOrderDescription(),
                    resolveAuthority(request.authorizedById()), file);
        }
        return null;
    }

    private Quotation resolveQuotation(Long quotationId, Party party) {
        if (quotationId == null) {
            return null;
        }
        Quotation q = quotationRepository.findDetailedById(quotationId)
                .orElseThrow(() -> new BusinessException("VALIDATION_FAILED", "Selected quotation no longer exists."));
        if (!q.getParty().getId().equals(party.getId())) {
            throw new BusinessException("VALIDATION_FAILED", "Selected quotation belongs to a different party.");
        }
        return q;
    }

    private SignatureAuthority resolveAuthority(Long id) {
        if (id == null) {
            return null;
        }
        return authorityRepository.findById(id)
                .orElseThrow(() -> new BusinessException("VALIDATION_FAILED", "Selected authorizer no longer exists."));
    }

    private List<BillItem> buildItems(Bill bill, List<BillItemRequest> itemRequests, TotalsCalculator.Totals totals) {
        List<BillItem> items = new ArrayList<>();
        int order = 0;
        for (BillItemRequest req : itemRequests) {
            TotalsCalculator.LineResult line = totals.lines().get(order);
            BillItem item = new BillItem();
            item.setBill(bill);
            item.setProduct(resolveProduct(req.productId()));
            item.setDescription(req.description().trim());
            item.setUnit(trim(req.unit()));
            item.setQuantity(line.quantity());
            item.setUnitPrice(line.unitPrice());
            item.setDiscount(line.discount());
            item.setLineTotal(line.lineTotal());
            item.setSortOrder(order++);
            items.add(item);
        }
        return items;
    }

    private Product resolveProduct(Long productId) {
        if (productId == null) {
            return null;
        }
        return productRepository.findById(productId)
                .orElseThrow(() -> new BusinessException("VALIDATION_FAILED", "Selected product no longer exists."));
    }

    private void deductStock(Bill bill, List<BillItem> items) {
        for (BillItem item : items) {
            if (item.getProduct() == null) {
                continue;
            }
            Product product = item.getProduct();
            BigDecimal current = Money.nz(product.getStockQty());
            if (current.compareTo(item.getQuantity()) < 0) {
                throw new BusinessException("INSUFFICIENT_STOCK",
                        "Insufficient stock for " + product.getName() + ". Available: " + current + ", required: " + item.getQuantity());
            }
            product.setStockQty(Money.scale(current.subtract(item.getQuantity())));
            productRepository.save(product);
            productService.recordMovement(product, "SALE", item.getQuantity().negate(), product.getPurchasePrice(),
                    "BILL", bill.getBillNo(), bill.getBillDate(), "Sold via bill " + bill.getBillNo());
        }
    }

    private void restoreStock(Bill bill, List<BillItem> items) {
        for (BillItem item : items) {
            if (item.getProduct() == null) {
                continue;
            }
            Product product = item.getProduct();
            product.setStockQty(Money.scale(Money.nz(product.getStockQty()).add(item.getQuantity())));
            productRepository.save(product);
            productService.recordMovement(product, "SALE_RETURN", item.getQuantity(), product.getPurchasePrice(),
                    "BILL_EDIT", bill.getBillNo(), LocalDate.now(), "Stock restored from bill change " + bill.getBillNo());
        }
    }

    @Transactional(readOnly = true)
    public BillResponse billResponse(Long id) {
        return toResponse(getDetailed(id), itemsOfWithProduct(id), challansOf(id));
    }

    @Transactional(readOnly = true)
    public ChallanResponse challanResponse(Long id) {
        Challan challan = getChallan(id);
        // touch associations inside the transaction
        challan.getParty().getName();
        if (challan.getBill() != null) {
            challan.getBill().getBillNo();
        }
        List<ChallanItem> items = challanItems(id);
        for (ChallanItem item : items) {
            if (item.getProduct() != null) {
                item.getProduct().getName();
            }
        }
        return toChallanResponse(challan, items);
    }

    public String deriveStatus(BigDecimal total, BigDecimal paid) {
        BigDecimal t = Money.nz(total);
        BigDecimal p = Money.nz(paid);
        if (p.compareTo(t) >= 0) {
            return "PAID";
        }
        if (p.signum() > 0) {
            return "PARTIAL";
        }
        return "UNPAID";
    }

    public BillResponse toResponse(Bill b, List<BillItem> items, List<Challan> challans) {
        SignatureAuthority a = b.getAuthorizedBy();
        List<BillItemResponse> itemResponses = items.stream()
                .map(i -> new BillItemResponse(i.getId(), i.getProduct() == null ? null : i.getProduct().getId(),
                        i.getProduct() == null ? null : i.getProduct().getName(), i.getDescription(), i.getUnit(),
                        Money.scale(i.getQuantity()), Money.scale(i.getUnitPrice()), Money.scale(i.getDiscount()),
                        Money.scale(i.getLineTotal())))
                .toList();
        List<ChallanSummary> summaries = challans.stream()
                .map(c -> new ChallanSummary(c.getId(), c.getChallanNo(), c.getChallanDate(), c.getStatus()))
                .toList();
        String challanNo = challans.isEmpty() ? null : challans.get(0).getChallanNo();
        Long challanId = challans.isEmpty() ? null : challans.get(0).getId();
        return new BillResponse(b.getId(), b.getUuid(), b.getBillNo(), b.getBillDate(), b.getParty().getId(),
                b.getParty().getName(), b.getWorkOrder() == null ? null : b.getWorkOrder().getId(),
                b.getWorkOrder() == null ? null : b.getWorkOrder().getWorkOrderNo(),
                b.getWorkOrder() == null ? null : b.getWorkOrder().getFileName(),
                b.getQuotation() == null ? null : b.getQuotation().getId(),
                b.getQuotation() == null ? null : b.getQuotation().getQuotationNo(),
                b.getBillType(), b.getStatus(), b.isLocked(), b.getVatType(), Money.scale(b.getVatPercent()),
                Money.scale(b.getAitPercent()), Money.scale(b.getSubtotal()), Money.scale(b.getDiscount()),
                Money.scale(b.getVatAmount()), Money.scale(b.getAitAmount()), Money.scale(b.getTotalAmount()),
                Money.scale(b.getPaidAmount()), Money.scale(b.getDueAmount()), b.getNotes(),
                a == null ? null : a.getId(), a == null ? null : a.getName(), a == null ? null : a.getDesignation(),
                a == null ? null : a.getSignaturePath(), challanNo, challanId, itemResponses, summaries);
    }

    public ChallanResponse toChallanResponse(Challan c, List<ChallanItem> items) {
        List<ChallanItemResponse> it = items.stream()
                .map(i -> new ChallanItemResponse(i.getId(), i.getProduct() == null ? null : i.getProduct().getId(),
                        i.getProduct() == null ? null : i.getProduct().getName(), i.getDescription(), i.getUnit(),
                        Money.scale(i.getQuantity())))
                .toList();
        return new ChallanResponse(c.getId(), c.getUuid(), c.getChallanNo(), c.getChallanDate(),
                c.getBill() == null ? null : c.getBill().getId(), c.getBill() == null ? null : c.getBill().getBillNo(),
                c.getParty().getId(), c.getParty().getName(), c.getStatus(), c.getDeliveryNote(), c.getReceivedBy(), it);
    }

    private String trim(String v) { return v == null ? null : v.trim(); }
    private String blankToNull(String v) { return v == null || v.isBlank() ? null : v.trim(); }
}
