package com.solverbd.billchallan.party;

import com.solverbd.billchallan.common.exception.BusinessException;
import com.solverbd.billchallan.common.exception.NotFoundException;
import com.solverbd.billchallan.common.util.Money;
import com.solverbd.billchallan.party.dto.PartyDtos.PartyOption;
import com.solverbd.billchallan.party.dto.PartyDtos.PartyRequest;
import com.solverbd.billchallan.party.dto.PartyDtos.PartyResponse;
import com.solverbd.billchallan.sales.Bill;
import com.solverbd.billchallan.sales.BillRepository;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.jdbc.core.JdbcTemplate;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;

import java.math.BigDecimal;
import java.util.HashMap;
import java.util.List;
import java.util.Map;

@Service
public class PartyService {

    private final PartyRepository partyRepository;
    private final BillRepository billRepository;
    private final JdbcTemplate jdbcTemplate;

    public PartyService(PartyRepository partyRepository, BillRepository billRepository, JdbcTemplate jdbcTemplate) {
        this.partyRepository = partyRepository;
        this.billRepository = billRepository;
        this.jdbcTemplate = jdbcTemplate;
    }

    @Transactional(readOnly = true)
    public Page<Party> search(String search, String type, Boolean active, Pageable pageable) {
        return partyRepository.search(blankToNull(search), blankToNull(type), active, pageable);
    }

    @Transactional(readOnly = true)
    public Party get(Long id) {
        return partyRepository.findById(id).orElseThrow(() -> new NotFoundException("Factory/client not found"));
    }

    @Transactional(readOnly = true)
    public List<PartyOption> options(String type) {
        List<Party> parties = blankToNull(type) == null
                ? partyRepository.findAllByIsActiveTrueOrderByNameAsc()
                : partyRepository.findAllByIsActiveTrueAndPartyTypeOrderByNameAsc(type.toUpperCase());
        return parties.stream().map(p -> new PartyOption(p.getId(), p.getName(), p.getCode(), p.getPartyType())).toList();
    }

    @Transactional
    public Party create(PartyRequest request) {
        if (partyRepository.existsByCodeIgnoreCase(request.code().trim())) {
            throw new BusinessException("VALIDATION_FAILED", "Party code is already in use.");
        }
        Party party = new Party();
        apply(party, request);
        return partyRepository.save(party);
    }

    @Transactional
    public Party update(Long id, PartyRequest request) {
        Party party = get(id);
        if (partyRepository.existsByCodeIgnoreCaseAndIdNot(request.code().trim(), id)) {
            throw new BusinessException("VALIDATION_FAILED", "Party code is already in use.");
        }
        apply(party, request);
        return partyRepository.save(party);
    }

    @Transactional
    public void toggle(Long id) {
        Party party = get(id);
        party.setIsActive(!Boolean.TRUE.equals(party.getIsActive()));
        partyRepository.save(party);
    }

    @Transactional(readOnly = true)
    public PartyResponse toResponse(Party p) {
        Map<String, BigDecimal> sums = ledgerSums(p.getId());
        BigDecimal billed = Money.scale(sums.get("billed"));
        BigDecimal paid = Money.scale(sums.get("paid"));
        BigDecimal due = Money.scale(billed.subtract(paid).add(Money.nz(p.getOpeningBalance())));
        return new PartyResponse(p.getId(), p.getUuid(), p.getCode(), p.getName(), p.getPartyType(), p.getContactPerson(),
                p.getPhone(), p.getEmail(), p.getAddress(), p.getDistrict(), p.getGroupName(),
                Money.scale(p.getOpeningBalance()), Boolean.TRUE.equals(p.getIsActive()), billed, paid, due);
    }

    private Map<String, BigDecimal> ledgerSums(Long partyId) {
        Map<String, BigDecimal> result = new HashMap<>();
        BigDecimal billed = jdbcTemplate.queryForObject(
                "SELECT COALESCE(SUM(total_amount), 0) FROM bills WHERE party_id = ? AND is_active = TRUE",
                BigDecimal.class, partyId);
        BigDecimal paid = jdbcTemplate.queryForObject(
                "SELECT COALESCE(SUM(amount), 0) FROM money_receipts WHERE party_id = ? AND is_active = TRUE",
                BigDecimal.class, partyId);
        result.put("billed", billed == null ? BigDecimal.ZERO : billed);
        result.put("paid", paid == null ? BigDecimal.ZERO : paid);
        return result;
    }

    private void apply(Party party, PartyRequest r) {
        party.setCode(r.code().trim().toUpperCase());
        party.setName(r.name().trim());
        party.setPartyType(r.partyType());
        party.setContactPerson(trim(r.contactPerson()));
        party.setPhone(trim(r.phone()));
        party.setEmail(trim(r.email()));
        party.setAddress(trim(r.address()));
        party.setDistrict(trim(r.district()));
        party.setGroupName(trim(r.groupName()));
        party.setOpeningBalance(Money.scale(r.openingBalance()));
        party.setIsActive(r.active());
    }

    private String trim(String v) { return v == null ? null : v.trim(); }
    private String blankToNull(String v) { return v == null || v.isBlank() ? null : v.trim(); }
}
