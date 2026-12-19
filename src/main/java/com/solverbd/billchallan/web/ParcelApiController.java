package com.solverbd.billchallan.web;

import com.solverbd.billchallan.common.dto.PageResponse;
import com.solverbd.billchallan.parcel.ParcelService;
import com.solverbd.billchallan.parcel.dto.ParcelDtos.ParcelRequest;
import com.solverbd.billchallan.parcel.dto.ParcelDtos.ParcelResponse;
import com.solverbd.billchallan.parcel.dto.ParcelDtos.ParcelReturnRequest;
import com.solverbd.billchallan.parcel.dto.ParcelDtos.ParcelReturnResponse;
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
import java.util.Map;

@RestController
@RequestMapping("/api/parcels")
public class ParcelApiController {

    private final ParcelService parcelService;

    public ParcelApiController(ParcelService parcelService) {
        this.parcelService = parcelService;
    }

    @GetMapping
    @PreAuthorize("hasAuthority('parcels.manage') or hasAuthority('parcel_returns.manage')")
    public PageResponse<ParcelResponse> list(@RequestParam(required = false) String search,
                                             @RequestParam(required = false) Long partyId,
                                             @RequestParam(required = false) String status,
                                             @RequestParam(required = false) LocalDate from,
                                             @RequestParam(required = false) LocalDate to,
                                             @RequestParam(defaultValue = "0") int page,
                                             @RequestParam(defaultValue = "10") int size) {
        return PageResponse.of(parcelService.search(search, partyId, status, from, to, PageUtils.pageable(page, size)),
                parcelService::toResponse);
    }

    @GetMapping("/{id}")
    @PreAuthorize("hasAuthority('parcels.manage') or hasAuthority('parcel_returns.manage')")
    public ParcelResponse get(@PathVariable Long id) {
        return parcelService.toResponse(parcelService.get(id));
    }

    @PostMapping
    @PreAuthorize("hasAuthority('parcels.manage')")
    public ResponseEntity<ParcelResponse> create(@Valid @RequestBody ParcelRequest request) {
        return ResponseEntity.status(HttpStatus.CREATED).body(parcelService.toResponse(parcelService.create(request)));
    }

    @PutMapping("/{id}")
    @PreAuthorize("hasAuthority('parcels.manage')")
    public ParcelResponse update(@PathVariable Long id, @Valid @RequestBody ParcelRequest request) {
        return parcelService.toResponse(parcelService.update(id, request));
    }

    @PostMapping("/{id}/toggle")
    @PreAuthorize("hasAuthority('parcels.manage')")
    public Map<String, Object> toggle(@PathVariable Long id) {
        parcelService.toggle(id);
        return Map.of("success", true);
    }

    // ---------- Parcel returns ----------

    @GetMapping("/returns")
    @PreAuthorize("hasAuthority('parcel_returns.manage') or hasAuthority('parcels.manage')")
    public PageResponse<ParcelReturnResponse> returns(@RequestParam(required = false) String search,
                                                      @RequestParam(required = false) Long partyId,
                                                      @RequestParam(required = false) LocalDate from,
                                                      @RequestParam(required = false) LocalDate to,
                                                      @RequestParam(defaultValue = "0") int page,
                                                      @RequestParam(defaultValue = "10") int size) {
        return PageResponse.of(parcelService.searchReturns(search, partyId, from, to, PageUtils.pageable(page, size)),
                parcelService::toReturnResponse);
    }

    @GetMapping("/returns/{id}")
    @PreAuthorize("hasAuthority('parcel_returns.manage') or hasAuthority('parcels.manage')")
    public ParcelReturnResponse getReturn(@PathVariable Long id) {
        return parcelService.toReturnResponse(parcelService.getReturn(id));
    }

    @PostMapping("/returns")
    @PreAuthorize("hasAuthority('parcel_returns.manage')")
    public ResponseEntity<ParcelReturnResponse> createReturn(@Valid @RequestBody ParcelReturnRequest request) {
        return ResponseEntity.status(HttpStatus.CREATED).body(parcelService.toReturnResponse(parcelService.createReturn(request)));
    }

    @PutMapping("/returns/{id}")
    @PreAuthorize("hasAuthority('parcel_returns.manage')")
    public ParcelReturnResponse updateReturn(@PathVariable Long id, @Valid @RequestBody ParcelReturnRequest request) {
        return parcelService.toReturnResponse(parcelService.updateReturn(id, request));
    }

    @PostMapping("/returns/{id}/toggle")
    @PreAuthorize("hasAuthority('parcel_returns.manage')")
    public Map<String, Object> toggleReturn(@PathVariable Long id) {
        parcelService.toggleReturn(id);
        return Map.of("success", true);
    }
}
