package com.solverbd.billchallan.salesreturn.dto;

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

public final class SalesReturnDtos {

    private SalesReturnDtos() {
    }

    public record SalesReturnItemRequest(
            @NotNull(message = "Product is required") Long productId,
            @Size(max = 255) String description,
            @Size(max = 30) String unit,
            @NotNull(message = "Quantity is required") @DecimalMin(value = "0.01", message = "Quantity must be greater than zero") BigDecimal quantity,
            @NotNull(message = "Unit price is required") @DecimalMin(value = "0.0", message = "Unit price cannot be negative") BigDecimal unitPrice
    ) {
    }

    public record SalesReturnRequest(
            @NotNull(message = "Party is required") Long partyId,
            Long billId,
            LocalDate returnDate,
            @Size(max = 500) String reason,
            @Pattern(regexp = "CREDIT_NOTE|CASH_REFUND|ADJUST_BILL", message = "Invalid refund method") String refundMethod,
            @NotEmpty(message = "At least one item is required") @Valid List<SalesReturnItemRequest> items
    ) {
    }

    public record SalesReturnItemResponse(
            Long id, Long productId, String productName, String description, String unit, BigDecimal quantity,
            BigDecimal unitPrice, BigDecimal lineTotal
    ) {
    }

    public record SalesReturnResponse(
            Long id, String uuid, String returnNo, LocalDate returnDate, Long billId, String billNo,
            Long partyId, String partyName, String reason, BigDecimal subtotal, BigDecimal totalAmount,
            String refundMethod, List<SalesReturnItemResponse> items
    ) {
    }
}
