package com.solverbd.billchallan.supplier;

import com.solverbd.billchallan.common.exception.BusinessException;
import com.solverbd.billchallan.common.exception.NotFoundException;
import com.solverbd.billchallan.common.util.Money;
import com.solverbd.billchallan.supplier.dto.SupplierDtos.SupplierOption;
import com.solverbd.billchallan.supplier.dto.SupplierDtos.SupplierRequest;
import com.solverbd.billchallan.supplier.dto.SupplierDtos.SupplierResponse;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;

import java.util.List;

@Service
public class SupplierService {

    private final SupplierRepository supplierRepository;

    public SupplierService(SupplierRepository supplierRepository) {
        this.supplierRepository = supplierRepository;
    }

    @Transactional(readOnly = true)
    public Page<Supplier> search(String search, Boolean active, Pageable pageable) {
        return supplierRepository.search(blankToNull(search), active, pageable);
    }

    @Transactional(readOnly = true)
    public Supplier get(Long id) {
        return supplierRepository.findById(id).orElseThrow(() -> new NotFoundException("Supplier not found"));
    }

    @Transactional(readOnly = true)
    public List<SupplierOption> options() {
        return supplierRepository.findAllByIsActiveTrueOrderByNameAsc().stream()
                .map(s -> new SupplierOption(s.getId(), s.getName(), s.getCode())).toList();
    }

    @Transactional
    public Supplier create(SupplierRequest request) {
        if (supplierRepository.existsByCodeIgnoreCase(request.code().trim())) {
            throw new BusinessException("VALIDATION_FAILED", "Supplier code is already in use.");
        }
        Supplier supplier = new Supplier();
        apply(supplier, request);
        return supplierRepository.save(supplier);
    }

    @Transactional
    public Supplier update(Long id, SupplierRequest request) {
        Supplier supplier = get(id);
        if (supplierRepository.existsByCodeIgnoreCaseAndIdNot(request.code().trim(), id)) {
            throw new BusinessException("VALIDATION_FAILED", "Supplier code is already in use.");
        }
        apply(supplier, request);
        return supplierRepository.save(supplier);
    }

    @Transactional
    public void toggle(Long id) {
        Supplier supplier = get(id);
        supplier.setIsActive(!Boolean.TRUE.equals(supplier.getIsActive()));
        supplierRepository.save(supplier);
    }

    public SupplierResponse toResponse(Supplier s) {
        return new SupplierResponse(s.getId(), s.getUuid(), s.getCode(), s.getName(), s.getContactPerson(), s.getPhone(),
                s.getEmail(), s.getAddress(), s.getCategory(), Money.scale(s.getOpeningBalance()),
                Boolean.TRUE.equals(s.getIsActive()));
    }

    private void apply(Supplier s, SupplierRequest r) {
        s.setCode(r.code().trim().toUpperCase());
        s.setName(r.name().trim());
        s.setContactPerson(trim(r.contactPerson()));
        s.setPhone(trim(r.phone()));
        s.setEmail(trim(r.email()));
        s.setAddress(trim(r.address()));
        s.setCategory(trim(r.category()));
        s.setOpeningBalance(Money.scale(r.openingBalance()));
        s.setIsActive(r.active());
    }

    private String trim(String v) { return v == null ? null : v.trim(); }
    private String blankToNull(String v) { return v == null || v.isBlank() ? null : v.trim(); }
}
