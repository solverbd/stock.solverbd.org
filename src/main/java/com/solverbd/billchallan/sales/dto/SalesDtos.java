package com.solverbd.billchallan.sales.dto;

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

public final class SalesDtos {

    private SalesDtos() {
    }

    // ---------- Work orders ----------

    public record WorkOrderRequest(
            @NotNull(message = "Party is required") Long partyId,
            LocalDate workOrderDate,
            @Size(max = 200) String title,
            @Size(max = 1000) String description,
            LocalDate expectedDeliveryDate,
            @Pattern(regexp = "OPEN|IN_PROGRESS|COMPLETED|CANCELLED", message = "Invalid work order status") String status,
            @Size(max = 500) String notes,
            Long authorizedById
    ) {
    }

    public record WorkOrderResponse(
            Long id, String uuid, String workOrderNo, LocalDate workOrderDate, Long partyId, String partyName,
            String title, String description, String filePath, String fileName, String status,
            LocalDate expectedDeliveryDate, String notes, Long authorizedById, String authorizedByName,
            String authorizedDesignation, String authorizedSignaturePath, boolean billed
    ) {
    }

    // ---------- Bills ----------

    public record BillItemRequest(
            Long productId,
            @NotBlank(message = "Item description is required") @Size(max = 255) String description,
            @Size(max = 30) String unit,
            @NotNull(message = "Quantity is required") @DecimalMin(value = "0.01", message = "Quantity must be greater than zero") BigDecimal quantity,
            @NotNull(message = "Unit price is required") @DecimalMin(value = "0.0", message = "Unit price cannot be negative") BigDecimal unitPrice,
            @DecimalMin(value = "0.0", message = "Discount cannot be negative") BigDecimal discount
    ) {
    }

    public record BillRequest(
            @NotNull(message = "Party is required") Long partyId,
            LocalDate billDate,
            @Pattern(regexp = "GENERAL|REPAIR|SERVICE|OTHER", message = "Invalid bill type") String billType,
            Long quotationId,
            Long workOrderId,
            @Size(max = 200) String workOrderTitle,
            @Size(max = 1000) String workOrderDescription,
            @Pattern(regexp = "NONE|VAT_ON_TOTAL|AIT|VAT_AIT|VAT_ON_PRODUCT", message = "Invalid VAT type") String vatType,
            @DecimalMin(value = "0.0", message = "VAT percent cannot be negative") BigDecimal vatPercent,
            @DecimalMin(value = "0.0", message = "AIT percent cannot be negative") BigDecimal aitPercent,
            Long authorizedById,
            @Size(max = 1000) String notes,
            @NotEmpty(message = "At least one line item is required") @Valid List<BillItemRequest> items
    ) {
    }

    public record BillItemResponse(
            Long id, Long productId, String productName, String description, String unit,
            BigDecimal quantity, BigDecimal unitPrice, BigDecimal discount, BigDecimal lineTotal
    ) {
    }

    public record BillResponse(
            Long id, String uuid, String billNo, LocalDate billDate, Long partyId, String partyName,
            Long workOrderId, String workOrderNo, String workOrderFileName,
            Long quotationId, String quotationNo, String billType, String status, boolean locked,
            String vatType, BigDecimal vatPercent, BigDecimal aitPercent,
            BigDecimal subtotal, BigDecimal discount, BigDecimal vatAmount, BigDecimal aitAmount,
            BigDecimal totalAmount, BigDecimal paidAmount, BigDecimal dueAmount, String notes,
            Long authorizedById, String authorizedByName, String authorizedDesignation, String authorizedSignaturePath,
            String challanNo, Long challanId,
            List<BillItemResponse> items,
            List<ChallanSummary> challans
    ) {
    }

    public record ChallanSummary(Long id, String challanNo, LocalDate challanDate, String status) {
    }

    public record ChallanItemResponse(Long id, Long productId, String productName, String description, String unit, BigDecimal quantity) {
    }

    public record ChallanResponse(
            Long id, String uuid, String challanNo, LocalDate challanDate, Long billId, String billNo,
            Long partyId, String partyName, String status, String deliveryNote, String receivedBy,
            List<ChallanItemResponse> items
    ) {
    }

    public record ChallanRequest(
            LocalDate challanDate,
            @Size(max = 500) String deliveryNote,
            @Size(max = 120) String receivedBy
    ) {
    }

    public record BillOption(Long id, String billNo, LocalDate billDate, String partyName, BigDecimal totalAmount,
                             BigDecimal paidAmount, BigDecimal dueAmount, String status) {
    }
}
