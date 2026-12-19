package com.solverbd.billchallan.quotation.dto;

import jakarta.validation.Valid;
import jakarta.validation.constraints.DecimalMin;
import jakarta.validation.constraints.NotBlank;
import jakarta.validation.constraints.NotEmpty;
import jakarta.validation.constraints.NotNull;
import jakarta.validation.constraints.Pattern;
import jakarta.validation.constraints.Size;

import java.math.BigDecimal;
import java.time.LocalDate;
import java.util.List;

public final class QuotationDtos {

    private QuotationDtos() {
    }

    public record QuotationItemRequest(
            Long productId,
            @NotBlank(message = "Item description is required") @Size(max = 255) String description,
            @Size(max = 30) String unit,
            @NotNull(message = "Quantity is required") @DecimalMin(value = "0.01", message = "Quantity must be greater than zero") BigDecimal quantity,
            @NotNull(message = "Unit price is required") @DecimalMin(value = "0.0", message = "Unit price cannot be negative") BigDecimal unitPrice,
            @DecimalMin(value = "0.0", message = "Discount cannot be negative") BigDecimal discount
    ) {
    }

    public record QuotationRequest(
            @NotNull(message = "Party is required") Long partyId,
            LocalDate quotationDate,
            LocalDate validUntil,
            @Size(max = 200) String subject,
            @Pattern(regexp = "NONE|VAT_ON_TOTAL|AIT|VAT_AIT|VAT_ON_PRODUCT", message = "Invalid VAT type") String vatType,
            @DecimalMin(value = "0.0", message = "VAT percent cannot be negative") BigDecimal vatPercent,
            Long authorizedById,
            @Size(max = 1000) String notes,
            @NotEmpty(message = "At least one line item is required") @Valid List<QuotationItemRequest> items
    ) {
    }

    public record StatusRequest(
            @NotBlank(message = "Status is required")
            @Pattern(regexp = "DRAFT|SENT|ACCEPTED|REJECTED|EXPIRED", message = "Invalid quotation status") String status
    ) {
    }

    public record QuotationItemResponse(
            Long id, Long productId, String description, String unit, BigDecimal quantity, BigDecimal unitPrice,
            BigDecimal discount, BigDecimal lineTotal
    ) {
    }

    public record QuotationResponse(
            Long id, String uuid, String quotationNo, LocalDate quotationDate, Long partyId, String partyName,
            LocalDate validUntil, String status, String subject, String vatType, BigDecimal vatPercent,
            BigDecimal subtotal, BigDecimal discount, BigDecimal vatAmount, BigDecimal totalAmount,
            String notes, Long authorizedById, String authorizedByName, String authorizedDesignation,
            String authorizedSignaturePath, List<QuotationItemResponse> items
    ) {
    }
}
