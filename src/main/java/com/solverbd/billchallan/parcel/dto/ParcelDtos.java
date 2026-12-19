package com.solverbd.billchallan.parcel.dto;

import jakarta.validation.constraints.DecimalMin;
import jakarta.validation.constraints.NotBlank;
import jakarta.validation.constraints.NotNull;
import jakarta.validation.constraints.Pattern;
import jakarta.validation.constraints.Size;

import java.math.BigDecimal;
import java.time.LocalDate;

public final class ParcelDtos {

    private ParcelDtos() {
    }

    public record ParcelRequest(
            @NotNull(message = "Party is required") Long partyId,
            LocalDate parcelDate,
            @Size(max = 500) String description,
            @NotNull @DecimalMin(value = "0.0", message = "Quantity cannot be negative") BigDecimal quantity,
            @NotNull @DecimalMin(value = "0.0", message = "Weight cannot be negative") BigDecimal weight,
            @NotNull @DecimalMin(value = "0.0", message = "Amount cannot be negative") BigDecimal amount,
            @Pattern(regexp = "IN_STOCK|IN_TRANSIT|DELIVERED|RETURNED", message = "Invalid parcel status") String status,
            LocalDate deliveryDate,
            @Size(max = 120) String receivedBy,
            @Size(max = 500) String notes
    ) {
    }

    public record ParcelResponse(
            Long id, String uuid, String parcelNo, LocalDate parcelDate, Long partyId, String partyName,
            String description, BigDecimal quantity, BigDecimal weight, BigDecimal amount, String status,
            LocalDate deliveryDate, String receivedBy, String notes
    ) {
    }

    public record ParcelReturnRequest(
            @NotNull(message = "Party is required") Long partyId,
            Long parcelId,
            LocalDate returnDate,
            @NotNull @DecimalMin(value = "0.0", message = "Quantity cannot be negative") BigDecimal quantity,
            @NotNull @DecimalMin(value = "0.0", message = "Amount cannot be negative") BigDecimal amount,
            @Size(max = 500) String reason,
            @Pattern(regexp = "RECEIVED|PENDING|DAMAGED", message = "Invalid return status") String status
    ) {
    }

    public record ParcelReturnResponse(
            Long id, String uuid, String returnNo, LocalDate returnDate, Long parcelId, String parcelNo,
            Long partyId, String partyName, BigDecimal quantity, BigDecimal amount, String reason, String status
    ) {
    }
}
