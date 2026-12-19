package com.solverbd.billchallan.supplier.dto;

import jakarta.validation.constraints.DecimalMin;
import jakarta.validation.constraints.Email;
import jakarta.validation.constraints.NotBlank;
import jakarta.validation.constraints.NotNull;
import jakarta.validation.constraints.Size;

import java.math.BigDecimal;

public final class SupplierDtos {

    private SupplierDtos() {
    }

    public record SupplierRequest(
            @NotBlank(message = "Code is required") @Size(max = 40) String code,
            @NotBlank(message = "Name is required") @Size(max = 150) String name,
            @Size(max = 120) String contactPerson,
            @Size(max = 30) String phone,
            @Email(message = "Enter a valid email") @Size(max = 120) String email,
            @Size(max = 255) String address,
            @Size(max = 80) String category,
            @NotNull(message = "Opening balance is required") @DecimalMin(value = "0.0", message = "Opening balance cannot be negative") BigDecimal openingBalance,
            boolean active
    ) {
    }

    public record SupplierResponse(
            Long id, String uuid, String code, String name, String contactPerson, String phone, String email,
            String address, String category, BigDecimal openingBalance, boolean active
    ) {
    }

    public record SupplierOption(Long id, String name, String code) {
    }
}
