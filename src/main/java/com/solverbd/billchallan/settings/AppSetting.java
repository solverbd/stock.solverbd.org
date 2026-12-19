package com.solverbd.billchallan.settings;

import com.solverbd.billchallan.common.entity.BaseEntity;
import jakarta.persistence.Column;
import jakarta.persistence.Entity;
import jakarta.persistence.Table;
import java.math.BigDecimal;

@Entity
@Table(name = "app_settings")
public class AppSetting extends BaseEntity {

    @Column(name = "company_name", nullable = false, length = 150)
    private String companyName;

    @Column(name = "company_address", length = 255)
    private String companyAddress;

    @Column(name = "company_phone", length = 60)
    private String companyPhone;

    @Column(name = "company_email", length = 120)
    private String companyEmail;

    @Column(name = "logo_path", length = 255)
    private String logoPath;

    @Column(name = "currency", nullable = false, length = 10)
    private String currency;

    @Column(name = "default_vat_percent", nullable = false, precision = 6, scale = 2)
    private BigDecimal defaultVatPercent;

    @Column(name = "default_ait_percent", nullable = false, precision = 6, scale = 2)
    private BigDecimal defaultAitPercent;

    @Column(name = "bank_details", length = 500)
    private String bankDetails;

    @Column(name = "terms_and_conditions", length = 1000)
    private String termsAndConditions;

    @Column(name = "invoice_footer", length = 255)
    private String invoiceFooter;


    public String getCompanyName() { return companyName; }
    public void setCompanyName(String companyName) { this.companyName = companyName; }

    public String getCompanyAddress() { return companyAddress; }
    public void setCompanyAddress(String companyAddress) { this.companyAddress = companyAddress; }

    public String getCompanyPhone() { return companyPhone; }
    public void setCompanyPhone(String companyPhone) { this.companyPhone = companyPhone; }

    public String getCompanyEmail() { return companyEmail; }
    public void setCompanyEmail(String companyEmail) { this.companyEmail = companyEmail; }

    public String getLogoPath() { return logoPath; }
    public void setLogoPath(String logoPath) { this.logoPath = logoPath; }

    public String getCurrency() { return currency; }
    public void setCurrency(String currency) { this.currency = currency; }

    public BigDecimal getDefaultVatPercent() { return defaultVatPercent; }
    public void setDefaultVatPercent(BigDecimal defaultVatPercent) { this.defaultVatPercent = defaultVatPercent; }

    public BigDecimal getDefaultAitPercent() { return defaultAitPercent; }
    public void setDefaultAitPercent(BigDecimal defaultAitPercent) { this.defaultAitPercent = defaultAitPercent; }

    public String getBankDetails() { return bankDetails; }
    public void setBankDetails(String bankDetails) { this.bankDetails = bankDetails; }

    public String getTermsAndConditions() { return termsAndConditions; }
    public void setTermsAndConditions(String termsAndConditions) { this.termsAndConditions = termsAndConditions; }

    public String getInvoiceFooter() { return invoiceFooter; }
    public void setInvoiceFooter(String invoiceFooter) { this.invoiceFooter = invoiceFooter; }

}
