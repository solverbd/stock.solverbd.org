package com.solverbd.billchallan.product.dto;

import jakarta.validation.constraints.DecimalMin;
import jakarta.validation.constraints.NotBlank;
import jakarta.validation.constraints.NotNull;
import jakarta.validation.constraints.Size;

import java.math.BigDecimal;
import java.time.LocalDate;

public final class ProductDtos {

    private ProductDtos() {
    }

    public record ProductRequest(
            @NotBlank(message = "Code is required") @Size(max = 40) String code,
            @NotBlank(message = "Product name is required") @Size(max = 160) String name,
            @Size(max = 80) String category,
            @Size(max = 80) String brand,
            @NotBlank(message = "Unit is required") @Size(max = 30) String unit,
            @Size(max = 255) String description,
            @NotNull @DecimalMin(value = "0.0", message = "Purchase price cannot be negative") BigDecimal purchasePrice,
            @NotNull @DecimalMin(value = "0.0", message = "Sale price cannot be negative") BigDecimal salePrice,
            @NotNull @DecimalMin(value = "0.0", message = "Opening stock cannot be negative") BigDecimal stockQty,
            @NotNull @DecimalMin(value = "0.0", message = "Reorder level cannot be negative") BigDecimal reorderLevel,
            boolean active
    ) {
    }

    public record ProductResponse(
            Long id, String uuid, String code, String name, String category, String brand, String unit,
            String description, BigDecimal purchasePrice, BigDecimal salePrice, BigDecimal stockQty,
            BigDecimal reorderLevel, boolean active, boolean lowStock
    ) {
    }

    public record ProductOption(Long id, String name, String code, String unit, BigDecimal salePrice, BigDecimal stockQty) {
    }

    public record StockAdjustmentRequest(
            @NotNull(message = "Product is required") Long productId,
            @NotBlank(message = "Movement type is required") String movementType,
            @NotNull(message = "Quantity is required") BigDecimal quantity,
            BigDecimal unitCost,
            LocalDate movementDate,
            @Size(max = 255) String note
    ) {
    }

    public record StockMovementResponse(
            Long id, Long productId, String productName, String productCode, String movementType,
            BigDecimal quantity, BigDecimal unitCost, String referenceType, String referenceNo,
            LocalDate movementDate, String note, String createdBy, java.time.LocalDateTime createdAt
    ) {
    }
}
