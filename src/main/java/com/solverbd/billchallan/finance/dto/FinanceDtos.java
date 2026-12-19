package com.solverbd.billchallan.finance.dto;

import jakarta.validation.Valid;
import jakarta.validation.constraints.DecimalMin;
import jakarta.validation.constraints.NotEmpty;
import jakarta.validation.constraints.NotNull;
import jakarta.validation.constraints.Pattern;
import jakarta.validation.constraints.Size;

import java.math.BigDecimal;
import java.time.LocalDate;
import java.util.List;

public final class FinanceDtos {

    private FinanceDtos() {
    }

    public record AllocationRequest(
            @NotNull(message = "Bill is required") Long billId,
            @NotNull(message = "Amount is required") @DecimalMin(value = "0.01", message = "Allocation amount must be greater than zero") BigDecimal amount
    ) {
    }

    public record MoneyReceiptRequest(
            LocalDate receiptDate,
            @NotNull(message = "Party is required") Long partyId,
            @NotNull(message = "Amount is required") @DecimalMin(value = "0.01", message = "Amount must be greater than zero") BigDecimal amount,
            @Pattern(regexp = "CASH|BANK|MOBILE_BANKING|CHEQUE", message = "Invalid payment method") String paymentMethod,
            @Size(max = 80) String referenceNo,
            @Size(max = 500) String notes,
            Long authorizedById,
            @Valid List<AllocationRequest> allocations
    ) {
    }

    public record AllocationResponse(Long id, Long billId, String billNo, LocalDate billDate, BigDecimal amount) {
    }

    public record MoneyReceiptResponse(
            Long id, String uuid, String receiptNo, LocalDate receiptDate, Long partyId, String partyName,
            BigDecimal amount, BigDecimal allocatedAmount, BigDecimal unallocatedAmount, String paymentMethod,
            String referenceNo, String notes, boolean locked,
            Long authorizedById, String authorizedByName, String authorizedDesignation, String authorizedSignaturePath,
            List<AllocationResponse> allocations
    ) {
    }

    public record DueBillOption(Long id, String billNo, LocalDate billDate, BigDecimal totalAmount,
                                BigDecimal paidAmount, BigDecimal dueAmount) {
    }
}
