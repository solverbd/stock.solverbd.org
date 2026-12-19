package com.solverbd.billchallan.finance;

import com.solverbd.billchallan.common.audit.AuditService;
import com.solverbd.billchallan.common.exception.BusinessException;
import com.solverbd.billchallan.common.exception.NotFoundException;
import com.solverbd.billchallan.common.util.Money;
import com.solverbd.billchallan.common.util.SequenceService;
import com.solverbd.billchallan.finance.dto.FinanceDtos.AllocationRequest;
import com.solverbd.billchallan.finance.dto.FinanceDtos.AllocationResponse;
import com.solverbd.billchallan.finance.dto.FinanceDtos.DueBillOption;
import com.solverbd.billchallan.finance.dto.FinanceDtos.MoneyReceiptRequest;
import com.solverbd.billchallan.finance.dto.FinanceDtos.MoneyReceiptResponse;
import com.solverbd.billchallan.party.Party;
import com.solverbd.billchallan.party.PartyService;
import com.solverbd.billchallan.sales.Bill;
import com.solverbd.billchallan.sales.BillRepository;
import com.solverbd.billchallan.sales.BillService;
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
import java.util.HashMap;
import java.util.List;
import java.util.Map;

@Service
public class MoneyReceiptService {

    private final MoneyReceiptRepository receiptRepository;
    private final MoneyReceiptAllocationRepository allocationRepository;
    private final BillRepository billRepository;
    private final BillService billService;
    private final PartyService partyService;
    private final SignatureAuthorityRepository authorityRepository;
    private final SequenceService sequenceService;
    private final AuditService auditService;
    private final CurrentUser currentUser;

    public MoneyReceiptService(MoneyReceiptRepository receiptRepository,
                               MoneyReceiptAllocationRepository allocationRepository,
                               BillRepository billRepository, BillService billService, PartyService partyService,
                               SignatureAuthorityRepository authorityRepository, SequenceService sequenceService,
                               AuditService auditService, CurrentUser currentUser) {
        this.receiptRepository = receiptRepository;
        this.allocationRepository = allocationRepository;
        this.billRepository = billRepository;
        this.billService = billService;
        this.partyService = partyService;
        this.authorityRepository = authorityRepository;
        this.sequenceService = sequenceService;
        this.auditService = auditService;
        this.currentUser = currentUser;
    }

    @Transactional(readOnly = true)
    public Page<MoneyReceipt> search(String search, Long partyId, String method, LocalDate from, LocalDate to, Pageable pageable) {
        return receiptRepository.search(blankToNull(search), partyId, blankToNull(method), from, to, pageable);
    }

    @Transactional(readOnly = true)
    public MoneyReceipt getDetailed(Long id) {
        return receiptRepository.findDetailedById(id).orElseThrow(() -> new NotFoundException("Money receipt not found"));
    }

    @Transactional(readOnly = true)
    public List<MoneyReceiptAllocation> allocationsOf(Long receiptId) {
        return allocationRepository.findByReceiptIdWithBill(receiptId);
    }

    @Transactional(readOnly = true)
    public List<DueBillOption> dueBills(Long partyId) {
        return billRepository.findDueByParty(partyId).stream()
                .map(b -> new DueBillOption(b.getId(), b.getBillNo(), b.getBillDate(), Money.scale(b.getTotalAmount()),
                        Money.scale(b.getPaidAmount()), Money.scale(b.getDueAmount())))
                .toList();
    }

    @Transactional
    public MoneyReceipt create(MoneyReceiptRequest request) {
        Party party = partyService.get(request.partyId());
        List<PendingAllocation> pending = validateAllocations(party, request.amount(), request.allocations());
        MoneyReceipt receipt = new MoneyReceipt();
        receipt.setReceiptNo(sequenceService.nextNumber("MR"));
        receipt.setPreparedById(currentUser.id());
        apply(receipt, request, party);
        receipt.setLocked(false);
        MoneyReceipt saved = receiptRepository.save(receipt);
        applyAllocations(saved, pending);
        auditService.record("MONEY_RECEIPT", saved.getId(), saved.getReceiptNo(), "CREATED", "Receipt amount " + saved.getAmount());
        return saved;
    }

    @Transactional
    public MoneyReceipt update(Long id, MoneyReceiptRequest request) {
        MoneyReceipt receipt = getDetailed(id);
        if (receipt.isLocked()) {
            throw new BusinessException("RECEIPT_LOCKED", "This money receipt is locked. Unlock it before making changes.");
        }
        Party party = partyService.get(request.partyId());
        reverseAllocations(receipt);
        List<PendingAllocation> pending = validateAllocations(party, request.amount(), request.allocations());
        apply(receipt, request, party);
        List<MoneyReceiptAllocation> existing = allocationRepository.findByReceiptId(receipt.getId());
        allocationRepository.deleteAll(existing);
        allocationRepository.flush();
        receipt.getAllocations().clear();
        applyAllocations(receipt, pending);
        auditService.record("MONEY_RECEIPT", receipt.getId(), receipt.getReceiptNo(), "UPDATED", "Receipt updated");
        return receipt;
    }

    @Transactional
    public MoneyReceipt lock(Long id) {
        MoneyReceipt receipt = getDetailed(id);
        receipt.setLocked(true);
        MoneyReceipt saved = receiptRepository.save(receipt);
        auditService.record("MONEY_RECEIPT", saved.getId(), saved.getReceiptNo(), "LOCKED", "Receipt locked");
        return saved;
    }

    @Transactional
    public MoneyReceipt unlock(Long id) {
        MoneyReceipt receipt = getDetailed(id);
        receipt.setLocked(false);
        MoneyReceipt saved = receiptRepository.save(receipt);
        auditService.record("MONEY_RECEIPT", saved.getId(), saved.getReceiptNo(), "UNLOCKED", "Receipt unlocked");
        return saved;
    }

    @Transactional
    public void cancel(Long id) {
        MoneyReceipt receipt = getDetailed(id);
        if (receipt.isLocked()) {
            throw new BusinessException("RECEIPT_LOCKED", "This money receipt is locked. Unlock it before cancelling.");
        }
        reverseAllocations(receipt);
        receipt.setIsActive(false);
        receiptRepository.save(receipt);
        auditService.record("MONEY_RECEIPT", receipt.getId(), receipt.getReceiptNo(), "CANCELLED", "Receipt cancelled");
    }

    // ---------- internals ----------

    @Transactional(readOnly = true)
    public MoneyReceiptResponse receiptResponse(Long id) {
        List<MoneyReceiptAllocation> allocations = allocationsOf(id);
        for (MoneyReceiptAllocation a : allocations) {
            a.getBill().getBillNo();
            a.getBill().getBillDate();
        }
        return toResponse(getDetailed(id), allocations);
    }

    private record PendingAllocation(Bill bill, BigDecimal amount) {
    }

    private List<PendingAllocation> validateAllocations(Party party, BigDecimal totalAmount, List<AllocationRequest> allocations) {
        List<PendingAllocation> result = new ArrayList<>();
        BigDecimal allocationSum = BigDecimal.ZERO;
        Map<Long, BigDecimal> already = new HashMap<>();
        if (allocations != null) {
            for (AllocationRequest a : allocations) {
                if (a.amount() == null || a.amount().signum() <= 0) {
                    throw new BusinessException("VALIDATION_FAILED", "Each allocation must be greater than zero.");
                }
                Bill bill = billRepository.findWithPartyById(a.billId())
                        .orElseThrow(() -> new BusinessException("VALIDATION_FAILED", "A selected bill no longer exists."));
                if (!bill.getParty().getId().equals(party.getId())) {
                    throw new BusinessException("VALIDATION_FAILED", "Bill " + bill.getBillNo() + " does not belong to the selected party.");
                }
                if (!bill.getIsActive()) {
                    throw new BusinessException("VALIDATION_FAILED", "Bill " + bill.getBillNo() + " is cancelled.");
                }
                if (bill.getStatus().equals("PAID") || Money.nz(bill.getDueAmount()).signum() <= 0) {
                    throw new BusinessException("BUSINESS_RULE_VIOLATION", "Bill " + bill.getBillNo() + " is already fully paid.");
                }
                BigDecimal due = Money.scale(bill.getDueAmount()).subtract(already.getOrDefault(bill.getId(), BigDecimal.ZERO));
                if (a.amount().compareTo(due) > 0) {
                    throw new BusinessException("BUSINESS_RULE_VIOLATION",
                            "Allocation " + a.amount() + " exceeds the due amount " + due + " of bill " + bill.getBillNo() + ".");
                }
                already.merge(bill.getId(), a.amount(), BigDecimal::add);
                allocationSum = allocationSum.add(a.amount());
                result.add(new PendingAllocation(bill, a.amount()));
            }
        }
        if (allocationSum.compareTo(totalAmount) > 0) {
            throw new BusinessException("BUSINESS_RULE_VIOLATION", "Total allocation cannot exceed the receipt amount.");
        }
        return result;
    }

    private void applyAllocations(MoneyReceipt receipt, List<PendingAllocation> pending) {
        if (receipt.getAllocations() == null) {
            receipt.setAllocations(new ArrayList<>());
        }
        for (PendingAllocation pa : pending) {
            MoneyReceiptAllocation alloc = new MoneyReceiptAllocation();
            alloc.setReceipt(receipt);
            alloc.setBill(pa.bill());
            alloc.setAmount(Money.scale(pa.amount()));
            receipt.getAllocations().add(alloc);
        }
        receiptRepository.save(receipt);
        for (PendingAllocation pa : pending) {
            Bill bill = pa.bill();
            BigDecimal paid = Money.scale(Money.nz(bill.getPaidAmount()).add(pa.amount()));
            bill.setPaidAmount(paid);
            bill.setDueAmount(Money.scale(Money.nz(bill.getTotalAmount()).subtract(paid)));
            bill.setStatus(billService.deriveStatus(bill.getTotalAmount(), paid));
            billRepository.save(bill);
        }
    }

    private void reverseAllocations(MoneyReceipt receipt) {
        for (MoneyReceiptAllocation alloc : allocationRepository.findByReceiptIdWithBill(receipt.getId())) {
            Bill bill = alloc.getBill();
            BigDecimal paid = Money.scale(Money.nz(bill.getPaidAmount()).subtract(alloc.getAmount()));
            if (paid.signum() < 0) {
                paid = BigDecimal.ZERO.setScale(2);
            }
            bill.setPaidAmount(paid);
            bill.setDueAmount(Money.scale(Money.nz(bill.getTotalAmount()).subtract(paid)));
            bill.setStatus(billService.deriveStatus(bill.getTotalAmount(), paid));
            billRepository.save(bill);
        }
    }

    private void apply(MoneyReceipt receipt, MoneyReceiptRequest r, Party party) {
        receipt.setReceiptDate(r.receiptDate() == null ? LocalDate.now() : r.receiptDate());
        receipt.setParty(party);
        receipt.setAmount(Money.scale(r.amount()));
        receipt.setPaymentMethod(r.paymentMethod() == null ? "CASH" : r.paymentMethod());
        receipt.setReferenceNo(trim(r.referenceNo()));
        receipt.setNotes(trim(r.notes()));
        receipt.setAuthorizedBy(resolveAuthority(r.authorizedById()));
    }

    private SignatureAuthority resolveAuthority(Long id) {
        if (id == null) {
            return null;
        }
        return authorityRepository.findById(id)
                .orElseThrow(() -> new BusinessException("VALIDATION_FAILED", "Selected authorizer no longer exists."));
    }

    public MoneyReceiptResponse toResponse(MoneyReceipt r, List<MoneyReceiptAllocation> allocations) {
        SignatureAuthority a = r.getAuthorizedBy();
        BigDecimal allocated = allocations.stream().map(MoneyReceiptAllocation::getAmount).reduce(BigDecimal.ZERO, BigDecimal::add);
        List<AllocationResponse> allocResponses = allocations.stream()
                .map(al -> new AllocationResponse(al.getId(), al.getBill().getId(), al.getBill().getBillNo(),
                        al.getBill().getBillDate(), Money.scale(al.getAmount())))
                .toList();
        return new MoneyReceiptResponse(r.getId(), r.getUuid(), r.getReceiptNo(), r.getReceiptDate(),
                r.getParty().getId(), r.getParty().getName(), Money.scale(r.getAmount()), Money.scale(allocated),
                Money.scale(Money.nz(r.getAmount()).subtract(allocated)), r.getPaymentMethod(), r.getReferenceNo(),
                r.getNotes(), r.isLocked(), a == null ? null : a.getId(), a == null ? null : a.getName(),
                a == null ? null : a.getDesignation(), a == null ? null : a.getSignaturePath(), allocResponses);
    }

    private String trim(String v) { return v == null ? null : v.trim(); }
    private String blankToNull(String v) { return v == null || v.isBlank() ? null : v.trim(); }
}
