package com.solverbd.billchallan.sales;

import com.solverbd.billchallan.common.exception.BusinessException;
import com.solverbd.billchallan.common.exception.NotFoundException;
import com.solverbd.billchallan.common.service.FileStorageService;
import com.solverbd.billchallan.common.util.SequenceService;
import com.solverbd.billchallan.party.Party;
import com.solverbd.billchallan.party.PartyService;
import com.solverbd.billchallan.sales.dto.SalesDtos.WorkOrderRequest;
import com.solverbd.billchallan.sales.dto.SalesDtos.WorkOrderResponse;
import com.solverbd.billchallan.security.CurrentUser;
import com.solverbd.billchallan.settings.SignatureAuthority;
import com.solverbd.billchallan.settings.SignatureAuthorityRepository;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;
import org.springframework.web.multipart.MultipartFile;

import java.time.LocalDate;
import java.util.List;

@Service
public class WorkOrderService {

    private final WorkOrderRepository workOrderRepository;
    private final BillRepository billRepository;
    private final PartyService partyService;
    private final SignatureAuthorityRepository authorityRepository;
    private final FileStorageService fileStorageService;
    private final SequenceService sequenceService;
    private final CurrentUser currentUser;

    public WorkOrderService(WorkOrderRepository workOrderRepository, BillRepository billRepository,
                            PartyService partyService, SignatureAuthorityRepository authorityRepository,
                            FileStorageService fileStorageService, SequenceService sequenceService,
                            CurrentUser currentUser) {
        this.workOrderRepository = workOrderRepository;
        this.billRepository = billRepository;
        this.partyService = partyService;
        this.authorityRepository = authorityRepository;
        this.fileStorageService = fileStorageService;
        this.sequenceService = sequenceService;
        this.currentUser = currentUser;
    }

    @Transactional(readOnly = true)
    public Page<WorkOrder> search(String search, Long partyId, String status, LocalDate from, LocalDate to, Pageable pageable) {
        return workOrderRepository.search(blankToNull(search), partyId, blankToNull(status), from, to, pageable);
    }

    @Transactional(readOnly = true)
    public WorkOrder get(Long id) {
        return workOrderRepository.findDetailedById(id).orElseThrow(() -> new NotFoundException("Work order not found"));
    }

    @Transactional(readOnly = true)
    public List<WorkOrder> openForParty(Long partyId) {
        return workOrderRepository.findOpenByParty(partyId);
    }

    @Transactional
    public WorkOrder create(WorkOrderRequest request, MultipartFile file) {
        if (file == null || file.isEmpty()) {
            throw new BusinessException("VALIDATION_FAILED", "A work order file is required.");
        }
        FileStorageService.StoredFile stored = fileStorageService.storeWorkOrderFile(file);
        WorkOrder wo = new WorkOrder();
        wo.setWorkOrderNo(sequenceService.nextNumber("WO"));
        wo.setPreparedById(currentUser.id());
        wo.setFilePath(stored.relativePath());
        wo.setFileName(stored.originalName());
        apply(wo, request);
        return workOrderRepository.save(wo);
    }

    @Transactional
    public WorkOrder createFromBill(Party party, String title, String description, SignatureAuthority authorizedBy,
                                    MultipartFile file) {
        WorkOrder wo = new WorkOrder();
        wo.setWorkOrderNo(sequenceService.nextNumber("WO"));
        wo.setParty(party);
        wo.setWorkOrderDate(LocalDate.now());
        wo.setTitle(title == null || title.isBlank() ? "Work order for " + party.getName() : title.trim());
        wo.setDescription(description);
        wo.setStatus("OPEN");
        wo.setPreparedById(currentUser.id());
        wo.setAuthorizedBy(authorizedBy);
        if (file != null && !file.isEmpty()) {
            FileStorageService.StoredFile stored = fileStorageService.storeWorkOrderFile(file);
            wo.setFilePath(stored.relativePath());
            wo.setFileName(stored.originalName());
        }
        return workOrderRepository.save(wo);
    }

    @Transactional
    public WorkOrder update(Long id, WorkOrderRequest request, MultipartFile file) {
        WorkOrder wo = get(id);
        apply(wo, request);
        if (file != null && !file.isEmpty()) {
            FileStorageService.StoredFile stored = fileStorageService.storeWorkOrderFile(file);
            wo.setFilePath(stored.relativePath());
            wo.setFileName(stored.originalName());
        }
        return workOrderRepository.save(wo);
    }

    @Transactional
    public WorkOrder uploadFile(Long id, MultipartFile file) {
        WorkOrder wo = get(id);
        if (file == null || file.isEmpty()) {
            throw new BusinessException("VALIDATION_FAILED", "Please choose a file to upload.");
        }
        FileStorageService.StoredFile stored = fileStorageService.storeWorkOrderFile(file);
        wo.setFilePath(stored.relativePath());
        wo.setFileName(stored.originalName());
        return workOrderRepository.save(wo);
    }

    @Transactional
    public WorkOrder updateStatus(Long id, String status) {
        WorkOrder wo = get(id);
        if (status == null || !List.of("OPEN", "IN_PROGRESS", "COMPLETED", "CANCELLED").contains(status)) {
            throw new BusinessException("VALIDATION_FAILED", "Invalid work order status.");
        }
        wo.setStatus(status);
        return workOrderRepository.save(wo);
    }

    @Transactional
    public void delete(Long id) {
        WorkOrder wo = get(id);
        if (billRepository.countByWorkOrderId(id) > 0) {
            throw new BusinessException("BUSINESS_RULE_VIOLATION", "This work order is linked to a bill and cannot be removed.");
        }
        wo.setIsActive(false);
        workOrderRepository.save(wo);
    }

    public WorkOrderResponse toResponse(WorkOrder w) {
        SignatureAuthority a = w.getAuthorizedBy();
        return new WorkOrderResponse(w.getId(), w.getUuid(), w.getWorkOrderNo(), w.getWorkOrderDate(),
                w.getParty().getId(), w.getParty().getName(), w.getTitle(), w.getDescription(),
                w.getFilePath(), w.getFileName(), w.getStatus(), w.getExpectedDeliveryDate(), w.getNotes(),
                a == null ? null : a.getId(), a == null ? null : a.getName(),
                a == null ? null : a.getDesignation(), a == null ? null : a.getSignaturePath(),
                billRepository.countByWorkOrderId(w.getId()) > 0);
    }

    private void apply(WorkOrder wo, WorkOrderRequest r) {
        wo.setParty(partyService.get(r.partyId()));
        wo.setWorkOrderDate(r.workOrderDate() == null ? LocalDate.now() : r.workOrderDate());
        wo.setTitle(r.title() == null || r.title().isBlank() ? "Work order" : r.title().trim());
        wo.setDescription(trim(r.description()));
        wo.setExpectedDeliveryDate(r.expectedDeliveryDate());
        wo.setStatus(r.status() == null ? "OPEN" : r.status());
        wo.setNotes(trim(r.notes()));
        wo.setAuthorizedBy(resolveAuthority(r.authorizedById()));
    }

    private SignatureAuthority resolveAuthority(Long id) {
        if (id == null) {
            return null;
        }
        return authorityRepository.findById(id)
                .orElseThrow(() -> new BusinessException("VALIDATION_FAILED", "Selected authorizer no longer exists."));
    }

    private String trim(String v) { return v == null ? null : v.trim(); }
    private String blankToNull(String v) { return v == null || v.isBlank() ? null : v.trim(); }
}
