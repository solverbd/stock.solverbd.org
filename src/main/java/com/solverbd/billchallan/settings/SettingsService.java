package com.solverbd.billchallan.settings;

import com.solverbd.billchallan.common.exception.BusinessException;
import com.solverbd.billchallan.common.exception.NotFoundException;
import com.solverbd.billchallan.common.service.FileStorageService;
import com.solverbd.billchallan.settings.dto.SettingsDtos.AuthorityRequest;
import com.solverbd.billchallan.settings.dto.SettingsDtos.AuthorityResponse;
import com.solverbd.billchallan.settings.dto.SettingsDtos.CompanySettingsRequest;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;
import org.springframework.web.multipart.MultipartFile;

import java.math.BigDecimal;
import java.util.List;

@Service
public class SettingsService {

    private final AppSettingRepository settingRepository;
    private final SignatureAuthorityRepository authorityRepository;
    private final FileStorageService fileStorageService;

    public SettingsService(AppSettingRepository settingRepository,
                           SignatureAuthorityRepository authorityRepository,
                           FileStorageService fileStorageService) {
        this.settingRepository = settingRepository;
        this.authorityRepository = authorityRepository;
        this.fileStorageService = fileStorageService;
    }

    @Transactional
    public AppSetting getOrCreate() {
        return settingRepository.findFirstByOrderByIdAsc().orElseGet(() -> {
            AppSetting s = new AppSetting();
            s.setCompanyName("Solver");
            s.setCurrency("BDT");
            s.setDefaultVatPercent(BigDecimal.ZERO);
            s.setDefaultAitPercent(BigDecimal.ZERO);
            return settingRepository.save(s);
        });
    }

    @Transactional(readOnly = true)
    public AppSetting getCurrent() {
        return settingRepository.findFirstByOrderByIdAsc().orElse(null);
    }

    @Transactional
    public AppSetting updateCompany(CompanySettingsRequest request) {
        AppSetting s = getOrCreate();
        s.setCompanyName(request.companyName().trim());
        s.setCompanyAddress(trim(request.companyAddress()));
        s.setCompanyPhone(trim(request.companyPhone()));
        s.setCompanyEmail(trim(request.companyEmail()));
        s.setCurrency(blankDefault(request.currency(), "BDT"));
        s.setDefaultVatPercent(request.defaultVatPercent());
        s.setDefaultAitPercent(request.defaultAitPercent());
        s.setBankDetails(trim(request.bankDetails()));
        s.setTermsAndConditions(trim(request.termsAndConditions()));
        s.setInvoiceFooter(trim(request.invoiceFooter()));
        return settingRepository.save(s);
    }

    @Transactional
    public AppSetting updateLogo(MultipartFile file) {
        AppSetting s = getOrCreate();
        FileStorageService.StoredFile stored = fileStorageService.storeLogo(file);
        if (stored != null) {
            s.setLogoPath(stored.relativePath());
        }
        return settingRepository.save(s);
    }

    // ---- Signature authorities ----

    @Transactional(readOnly = true)
    public Page<SignatureAuthority> searchAuthorities(String search, String type, Boolean active, Pageable pageable) {
        return authorityRepository.search(blankToNull(search), blankToNull(type), active, pageable);
    }

    @Transactional(readOnly = true)
    public List<SignatureAuthority> activeAuthorities() {
        return authorityRepository.findAllByIsActiveTrueOrderByDisplayOrderAscNameAsc();
    }

    @Transactional(readOnly = true)
    public SignatureAuthority getAuthority(Long id) {
        return authorityRepository.findById(id).orElseThrow(() -> new NotFoundException("Authority not found"));
    }

    @Transactional
    public SignatureAuthority createAuthority(AuthorityRequest request) {
        SignatureAuthority a = new SignatureAuthority();
        apply(a, request);
        return authorityRepository.save(a);
    }

    @Transactional
    public SignatureAuthority updateAuthority(Long id, AuthorityRequest request) {
        SignatureAuthority a = getAuthority(id);
        apply(a, request);
        return authorityRepository.save(a);
    }

    @Transactional
    public SignatureAuthority uploadSignature(Long id, MultipartFile file) {
        SignatureAuthority a = getAuthority(id);
        FileStorageService.StoredFile stored = fileStorageService.storeSignature(file);
        if (stored == null) {
            throw new BusinessException("VALIDATION_FAILED", "Please choose a signature image to upload.");
        }
        a.setSignaturePath(stored.relativePath());
        return authorityRepository.save(a);
    }

    @Transactional
    public void toggleAuthority(Long id) {
        SignatureAuthority a = getAuthority(id);
        a.setIsActive(!Boolean.TRUE.equals(a.getIsActive()));
        authorityRepository.save(a);
    }

    public AuthorityResponse toResponse(SignatureAuthority a) {
        return new AuthorityResponse(a.getId(), a.getUuid(), a.getName(), a.getDesignation(), a.getAuthorityType(),
                a.getPhone(), a.getEmail(), a.getSignaturePath(),
                a.getSignaturePath() != null && !a.getSignaturePath().isBlank(),
                a.getDisplayOrder(), Boolean.TRUE.equals(a.getIsActive()));
    }

    private void apply(SignatureAuthority a, AuthorityRequest request) {
        a.setName(request.name().trim());
        a.setDesignation(trim(request.designation()));
        a.setAuthorityType(request.authorityType());
        a.setPhone(trim(request.phone()));
        a.setEmail(trim(request.email()));
        a.setDisplayOrder(request.displayOrder() == null ? 0 : request.displayOrder());
        a.setIsActive(request.active());
    }

    private String trim(String v) { return v == null ? null : v.trim(); }
    private String blankToNull(String v) { return v == null || v.isBlank() ? null : v.trim(); }
    private String blankDefault(String v, String d) { return v == null || v.isBlank() ? d : v.trim(); }
}
