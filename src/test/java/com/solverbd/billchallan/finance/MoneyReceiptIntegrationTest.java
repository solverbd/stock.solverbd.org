package com.solverbd.billchallan.finance;

import com.solverbd.billchallan.common.IntegrationTest;
import org.junit.jupiter.api.Test;

import java.util.List;
import java.util.Map;

import static org.assertj.core.api.Assertions.assertThat;

class MoneyReceiptIntegrationTest extends IntegrationTest {

    @Test
    void allocationUpdatesBillPaidDueAndStatus() throws Exception {
        var party = createParty(unique("F"), "Receipt Party", "FACTORY");
        var product = createProduct(unique("PRD"), "Receipt Product", 100, 60, 50);
        var bill = createBill(party.get("id").asLong(), product.get("id").asLong(), 5, 100, false);
        long billId = bill.get("id").asLong();

        // Part payment
        var r1 = postJson("/api/money-receipts", Map.of(
                "partyId", party.get("id").asLong(), "amount", 200, "paymentMethod", "CASH",
                "allocations", List.of(Map.of("billId", billId, "amount", 200))));
        assertThat(r1.getResponse().getStatus()).isEqualTo(201);
        var receipt = read(r1);
        assertThat(receipt.get("receiptNo").asText()).startsWith("MR-");
        assertThat(receipt.get("allocatedAmount").decimalValue()).isEqualByComparingTo("200");
        assertThat(receipt.get("unallocatedAmount").decimalValue()).isEqualByComparingTo("0");

        var billAfter1 = read(getJson("/api/bills/" + billId));
        assertThat(billAfter1.get("paidAmount").decimalValue()).isEqualByComparingTo("200");
        assertThat(billAfter1.get("dueAmount").decimalValue()).isEqualByComparingTo("300");
        assertThat(billAfter1.get("status").asText()).isEqualTo("PARTIAL");

        // Pay remaining -> PAID
        var r2 = postJson("/api/money-receipts", Map.of(
                "partyId", party.get("id").asLong(), "amount", 300, "paymentMethod", "BANK",
                "allocations", List.of(Map.of("billId", billId, "amount", 300))));
        assertThat(r2.getResponse().getStatus()).isEqualTo(201);
        var billAfter2 = read(getJson("/api/bills/" + billId));
        assertThat(billAfter2.get("status").asText()).isEqualTo("PAID");
        assertThat(billAfter2.get("dueAmount").decimalValue()).isEqualByComparingTo("0");
    }

    @Test
    void overAllocationIsRejected() throws Exception {
        var party = createParty(unique("F"), "Over Alloc Party", "FACTORY");
        var product = createProduct(unique("PRD"), "Over Alloc Product", 100, 60, 50);
        var bill = createBill(party.get("id").asLong(), product.get("id").asLong(), 1, 100, false);

        var result = postJson("/api/money-receipts", Map.of(
                "partyId", party.get("id").asLong(), "amount", 500, "paymentMethod", "CASH",
                "allocations", List.of(Map.of("billId", bill.get("id").asLong(), "amount", 500))));
        assertThat(result.getResponse().getStatus()).isEqualTo(400);
        assertThat(read(result).get("code").asText()).isEqualTo("BUSINESS_RULE_VIOLATION");
    }

    @Test
    void allocationToDifferentPartysBillIsRejected() throws Exception {
        var partyA = createParty(unique("FA"), "Party A", "FACTORY");
        var partyB = createParty(unique("FB"), "Party B", "FACTORY");
        var product = createProduct(unique("PRD"), "Cross Party Product", 100, 60, 50);
        var billOfB = createBill(partyB.get("id").asLong(), product.get("id").asLong(), 1, 100, false);

        var result = postJson("/api/money-receipts", Map.of(
                "partyId", partyA.get("id").asLong(), "amount", 100, "paymentMethod", "CASH",
                "allocations", List.of(Map.of("billId", billOfB.get("id").asLong(), "amount", 100))));
        assertThat(result.getResponse().getStatus()).isEqualTo(400);
    }

    @Test
    void lockedReceiptCannotBeUpdatedAndCancelReversesAllocations() throws Exception {
        var party = createParty(unique("F"), "Lock Receipt Party", "FACTORY");
        var product = createProduct(unique("PRD"), "Lock Receipt Product", 100, 60, 50);
        var bill = createBill(party.get("id").asLong(), product.get("id").asLong(), 4, 100, false);
        long billId = bill.get("id").asLong();

        var created = read(postJson("/api/money-receipts", Map.of(
                "partyId", party.get("id").asLong(), "amount", 150, "paymentMethod", "CASH",
                "allocations", List.of(Map.of("billId", billId, "amount", 150)))));
        long receiptId = created.get("id").asLong();

        // Lock
        mockMvc.perform(org.springframework.test.web.servlet.request.MockMvcRequestBuilders
                .post("/api/money-receipts/" + receiptId + "/lock").with(superAdmin())
                .with(org.springframework.security.test.web.servlet.request.SecurityMockMvcRequestPostProcessors.csrf())).andReturn();
        var lockedUpdate = putJson("/api/money-receipts/" + receiptId,
                Map.of("partyId", party.get("id").asLong(), "amount", 100, "paymentMethod", "CASH"));
        assertThat(lockedUpdate.getResponse().getStatus()).isEqualTo(400);
        assertThat(read(lockedUpdate).get("code").asText()).isEqualTo("RECEIPT_LOCKED");

        // Unlock then cancel -> bill due restored
        mockMvc.perform(org.springframework.test.web.servlet.request.MockMvcRequestBuilders
                .post("/api/money-receipts/" + receiptId + "/unlock").with(superAdmin())
                .with(org.springframework.security.test.web.servlet.request.SecurityMockMvcRequestPostProcessors.csrf())).andReturn();
        mockMvc.perform(org.springframework.test.web.servlet.request.MockMvcRequestBuilders
                .post("/api/money-receipts/" + receiptId + "/cancel").with(superAdmin())
                .with(org.springframework.security.test.web.servlet.request.SecurityMockMvcRequestPostProcessors.csrf())).andReturn();

        var billAfter = read(getJson("/api/bills/" + billId));
        assertThat(billAfter.get("paidAmount").decimalValue()).isEqualByComparingTo("0");
        assertThat(billAfter.get("dueAmount").decimalValue()).isEqualByComparingTo("400");
        assertThat(billAfter.get("status").asText()).isEqualTo("UNPAID");
    }
}
