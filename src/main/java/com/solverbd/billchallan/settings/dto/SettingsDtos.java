package com.solverbd.billchallan.settings.dto;

import jakarta.validation.constraints.DecimalMax;
import jakarta.validation.constraints.DecimalMin;
import jakarta.validation.constraints.Email;
import jakarta.validation.constraints.NotBlank;
import jakarta.validation.constraints.NotNull;
import jakarta.validation.constraints.Pattern;
import jakarta.validation.constraints.Size;

import java.math.BigDecimal;

public final class SettingsDtos {

    private SettingsDtos() {
    }

    public record CompanySettingsRequest(
            @NotBlank(message = "Company name is required") @Size(max = 150) String companyName,
            @Size(max = 255) String companyAddress,
            @Size(max = 60) String companyPhone,
            @Email(message = "Enter a valid company email") @Size(max = 120) String companyEmail,
            @Size(max = 10) String currency,
            @NotNull @DecimalMin("0") @DecimalMax("100") BigDecimal defaultVatPercent,
            @NotNull @DecimalMin("0") @DecimalMax("100") BigDecimal defaultAitPercent,
            @Size(max = 500) String bankDetails,
            @Size(max = 1000) String termsAndConditions,
            @Size(max = 255) String invoiceFooter
    ) {
    }

    public record AuthorityRequest(
            @NotBlank(message = "Name is required") @Size(max = 120) String name,
            @Size(max = 120) String designation,
            @NotBlank(message = "Authority type is required")
            @Pattern(regexp = "PREPARER|CHECKER|AUTHORIZER", message = "Authority type must be PREPARER, CHECKER or AUTHORIZER") String authorityType,
            @Size(max = 30) String phone,
            @Email(message = "Enter a valid email") @Size(max = 120) String email,
            Integer displayOrder,
            boolean active
    ) {
    }

    public record AuthorityResponse(
            Long id,
            String uuid,
            String name,
            String designation,
            String authorityType,
            String phone,
            String email,
            String signaturePath,
            boolean hasSignature,
            int displayOrder,
            boolean active
    ) {
    }
}
