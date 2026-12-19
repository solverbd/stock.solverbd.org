package com.solverbd.billchallan.party.dto;

import jakarta.validation.constraints.DecimalMin;
import jakarta.validation.constraints.Email;
import jakarta.validation.constraints.NotBlank;
import jakarta.validation.constraints.NotNull;
import jakarta.validation.constraints.Pattern;
import jakarta.validation.constraints.Size;

import java.math.BigDecimal;

public final class PartyDtos {

    private PartyDtos() {
    }

    public record PartyRequest(
            @NotBlank(message = "Code is required") @Size(max = 40) String code,
            @NotBlank(message = "Name is required") @Size(max = 150) String name,
            @NotBlank(message = "Party type is required")
            @Pattern(regexp = "FACTORY|CLIENT", message = "Party type must be FACTORY or CLIENT") String partyType,
            @Size(max = 120) String contactPerson,
            @Size(max = 30) String phone,
            @Email(message = "Enter a valid email") @Size(max = 120) String email,
            @Size(max = 255) String address,
            @Size(max = 80) String district,
            @Size(max = 80) String groupName,
            @NotNull(message = "Opening balance is required") @DecimalMin(value = "0.0", message = "Opening balance cannot be negative") BigDecimal openingBalance,
            boolean active
    ) {
    }

    public record PartyResponse(
            Long id,
            String uuid,
            String code,
            String name,
            String partyType,
            String contactPerson,
            String phone,
            String email,
            String address,
            String district,
            String groupName,
            BigDecimal openingBalance,
            boolean active,
            BigDecimal totalBilled,
            BigDecimal totalPaid,
            BigDecimal dueAmount
    ) {
    }

    public record PartyOption(Long id, String name, String code, String partyType) {
    }
}
