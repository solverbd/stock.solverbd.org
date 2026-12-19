package com.solverbd.billchallan.parcel;

import com.solverbd.billchallan.common.exception.NotFoundException;
import com.solverbd.billchallan.common.util.Money;
import com.solverbd.billchallan.common.util.SequenceService;
import com.solverbd.billchallan.parcel.dto.ParcelDtos.ParcelRequest;
import com.solverbd.billchallan.parcel.dto.ParcelDtos.ParcelResponse;
import com.solverbd.billchallan.parcel.dto.ParcelDtos.ParcelReturnRequest;
import com.solverbd.billchallan.parcel.dto.ParcelDtos.ParcelReturnResponse;
import com.solverbd.billchallan.party.Party;
import com.solverbd.billchallan.party.PartyService;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;

import java.time.LocalDate;
import java.util.List;

@Service
public class ParcelService {

    private final ParcelRepository parcelRepository;
    private final ParcelReturnRepository returnRepository;
    private final PartyService partyService;
    private final SequenceService sequenceService;

    public ParcelService(ParcelRepository parcelRepository, ParcelReturnRepository returnRepository,
                         PartyService partyService, SequenceService sequenceService) {
        this.parcelRepository = parcelRepository;
        this.returnRepository = returnRepository;
        this.partyService = partyService;
        this.sequenceService = sequenceService;
    }

    @Transactional(readOnly = true)
    public Page<Parcel> search(String search, Long partyId, String status, LocalDate from, LocalDate to, Pageable pageable) {
        return parcelRepository.search(blankToNull(search), partyId, blankToNull(status), from, to, pageable);
    }

    @Transactional(readOnly = true)
    public Parcel get(Long id) {
        return parcelRepository.findDetailedById(id).orElseThrow(() -> new NotFoundException("Parcel not found"));
    }

    @Transactional
    public Parcel create(ParcelRequest request) {
        Party party = partyService.get(request.partyId());
        Parcel parcel = new Parcel();
        parcel.setParcelNo(sequenceService.nextNumber("PCL"));
        parcel.setParty(party);
        apply(parcel, request);
        return parcelRepository.save(parcel);
    }

    @Transactional
    public Parcel update(Long id, ParcelRequest request) {
        Parcel parcel = get(id);
        parcel.setParty(partyService.get(request.partyId()));
        apply(parcel, request);
        return parcelRepository.save(parcel);
    }

    @Transactional
    public void toggle(Long id) {
        Parcel parcel = get(id);
        parcel.setIsActive(!Boolean.TRUE.equals(parcel.getIsActive()));
        parcelRepository.save(parcel);
    }

    @Transactional
    public ParcelResponse toResponse(Parcel p) {
        return new ParcelResponse(p.getId(), p.getUuid(), p.getParcelNo(), p.getParcelDate(), p.getParty().getId(),
                p.getParty().getName(), p.getDescription(), Money.scale(p.getQuantity()), Money.scale(p.getWeight()),
                Money.scale(p.getAmount()), p.getStatus(), p.getDeliveryDate(), p.getReceivedBy(), p.getNotes());
    }

    // ---- Parcel returns ----

    @Transactional(readOnly = true)
    public Page<ParcelReturn> searchReturns(String search, Long partyId, LocalDate from, LocalDate to, Pageable pageable) {
        return returnRepository.search(blankToNull(search), partyId, from, to, pageable);
    }

    @Transactional(readOnly = true)
    public ParcelReturn getReturn(Long id) {
        return returnRepository.findDetailedById(id).orElseThrow(() -> new NotFoundException("Parcel return not found"));
    }

    @Transactional
    public ParcelReturn createReturn(ParcelReturnRequest request) {
        ParcelReturn ret = new ParcelReturn();
        ret.setReturnNo(sequenceService.nextNumber("PRTN"));
        applyReturn(ret, request);
        return returnRepository.save(ret);
    }

    @Transactional
    public ParcelReturn updateReturn(Long id, ParcelReturnRequest request) {
        ParcelReturn ret = getReturn(id);
        applyReturn(ret, request);
        return returnRepository.save(ret);
    }

    @Transactional
    public void toggleReturn(Long id) {
        ParcelReturn ret = getReturn(id);
        ret.setIsActive(!Boolean.TRUE.equals(ret.getIsActive()));
        returnRepository.save(ret);
    }

    public ParcelReturnResponse toReturnResponse(ParcelReturn r) {
        return new ParcelReturnResponse(r.getId(), r.getUuid(), r.getReturnNo(), r.getReturnDate(),
                r.getParcel() == null ? null : r.getParcel().getId(),
                r.getParcel() == null ? null : r.getParcel().getParcelNo(),
                r.getParty().getId(), r.getParty().getName(), Money.scale(r.getQuantity()),
                Money.scale(r.getAmount()), r.getReason(), r.getStatus());
    }

    private void apply(Parcel p, ParcelRequest r) {
        p.setParcelDate(r.parcelDate() == null ? LocalDate.now() : r.parcelDate());
        p.setDescription(trim(r.description()));
        p.setQuantity(Money.scale(r.quantity()));
        p.setWeight(Money.scale(r.weight()));
        p.setAmount(Money.scale(r.amount()));
        p.setStatus(r.status() == null ? "IN_STOCK" : r.status());
        p.setDeliveryDate(r.deliveryDate());
        p.setReceivedBy(trim(r.receivedBy()));
        p.setNotes(trim(r.notes()));
    }

    private void applyReturn(ParcelReturn ret, ParcelReturnRequest r) {
        ret.setReturnDate(r.returnDate() == null ? LocalDate.now() : r.returnDate());
        ret.setParty(partyService.get(r.partyId()));
        ret.setParcel(r.parcelId() == null ? null : get(r.parcelId()));
        ret.setQuantity(Money.scale(r.quantity()));
        ret.setAmount(Money.scale(r.amount()));
        ret.setReason(trim(r.reason()));
        ret.setStatus(r.status() == null ? "RECEIVED" : r.status());
    }

    private String trim(String v) { return v == null ? null : v.trim(); }
    private String blankToNull(String v) { return v == null || v.isBlank() ? null : v.trim(); }
}
