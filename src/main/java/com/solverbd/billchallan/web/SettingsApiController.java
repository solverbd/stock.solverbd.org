package com.solverbd.billchallan.web;

import com.solverbd.billchallan.common.audit.AuditEvent;
import com.solverbd.billchallan.common.audit.AuditEventRepository;
import com.solverbd.billchallan.common.dto.PageResponse;
import com.solverbd.billchallan.settings.SettingsService;
import com.solverbd.billchallan.settings.dto.SettingsDtos.AuthorityRequest;
import com.solverbd.billchallan.settings.dto.SettingsDtos.AuthorityResponse;
import com.solverbd.billchallan.settings.dto.SettingsDtos.CompanySettingsRequest;
import jakarta.validation.Valid;
import org.springframework.data.domain.Page;
import org.springframework.security.access.prepost.PreAuthorize;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.PathVariable;
import org.springframework.web.bind.annotation.PostMapping;
import org.springframework.web.bind.annotation.PutMapping;
import org.springframework.web.bind.annotation.RequestBody;
import org.springframework.web.bind.annotation.RequestMapping;
import org.springframework.web.bind.annotation.RequestParam;
import org.springframework.web.bind.annotation.RequestPart;
import org.springframework.web.bind.annotation.RestController;
import org.springframework.web.multipart.MultipartFile;

import java.util.HashMap;
import java.util.Map;

@RestController
@RequestMapping("/api/settings")
public class SettingsApiController {

    private final SettingsService settingsService;
    private final AuditEventRepository auditEventRepository;

    public SettingsApiController(SettingsService settingsService, AuditEventRepository auditEventRepository) {
        this.settingsService = settingsService;
        this.auditEventRepository = auditEventRepository;
    }

    @GetMapping("/company")
    public Map<String, Object> company() {
        return toCompanyMap();
    }

    @PutMapping("/company")
    @PreAuthorize("hasAuthority('settings.manage')")
    public Map<String, Object> updateCompany(@Valid @RequestBody CompanySettingsRequest request) {
        settingsService.updateCompany(request);
        return toCompanyMap();
    }

    @PostMapping("/logo")
    @PreAuthorize("hasAuthority('settings.manage')")
    public Map<String, Object> uploadLogo(@RequestPart("file") MultipartFile file) {
        settingsService.updateLogo(file);
        return toCompanyMap();
    }

    @GetMapping("/authorities")
    public PageResponse<AuthorityResponse> authorities(@RequestParam(required = false) String search,
                                                       @RequestParam(required = false) String type,
                                                       @RequestParam(required = false) Boolean active,
                                                       @RequestParam(defaultValue = "0") int page,
                                                       @RequestParam(defaultValue = "20") int size) {
        return PageResponse.of(settingsService.searchAuthorities(search, type, active, PageUtils.pageable(page, size, "displayOrder", "asc", "displayOrder")),
                settingsService::toResponse);
    }

    @GetMapping("/authorities/options")
    public java.util.List<AuthorityResponse> authorityOptions() {
        return settingsService.activeAuthorities().stream().map(settingsService::toResponse).toList();
    }

    @PostMapping("/authorities")
    @PreAuthorize("hasAuthority('authorizations.manage')")
    public AuthorityResponse createAuthority(@Valid @RequestBody AuthorityRequest request) {
        return settingsService.toResponse(settingsService.createAuthority(request));
    }

    @PutMapping("/authorities/{id}")
    @PreAuthorize("hasAuthority('authorizations.manage')")
    public AuthorityResponse updateAuthority(@PathVariable Long id, @Valid @RequestBody AuthorityRequest request) {
        return settingsService.toResponse(settingsService.updateAuthority(id, request));
    }

    @PostMapping("/authorities/{id}/signature")
    @PreAuthorize("hasAuthority('authorizations.manage')")
    public AuthorityResponse uploadSignature(@PathVariable Long id, @RequestPart("file") MultipartFile file) {
        return settingsService.toResponse(settingsService.uploadSignature(id, file));
    }

    @PostMapping("/authorities/{id}/toggle")
    @PreAuthorize("hasAuthority('authorizations.manage')")
    public Map<String, Object> toggleAuthority(@PathVariable Long id) {
        settingsService.toggleAuthority(id);
        return Map.of("success", true);
    }

    @GetMapping("/audit")
    @PreAuthorize("hasAuthority('settings.manage')")
    public PageResponse<AuditEvent> audit(@RequestParam(required = false) String search,
                                          @RequestParam(defaultValue = "0") int page,
                                          @RequestParam(defaultValue = "20") int size) {
        Page<AuditEvent> result = auditEventRepository.search(search, PageUtils.pageable(page, size, "id", "desc", "id"));
        return PageResponse.of(result);
    }

    private Map<String, Object> toCompanyMap() {
        var s = settingsService.getOrCreate();
        Map<String, Object> map = new HashMap<>();
        map.put("id", s.getId());
        map.put("companyName", s.getCompanyName());
        map.put("companyAddress", s.getCompanyAddress());
        map.put("companyPhone", s.getCompanyPhone());
        map.put("companyEmail", s.getCompanyEmail());
        map.put("currency", s.getCurrency());
        map.put("defaultVatPercent", s.getDefaultVatPercent());
        map.put("defaultAitPercent", s.getDefaultAitPercent());
        map.put("bankDetails", s.getBankDetails());
        map.put("termsAndConditions", s.getTermsAndConditions());
        map.put("invoiceFooter", s.getInvoiceFooter());
        map.put("logoPath", s.getLogoPath());
        return map;
    }
}
