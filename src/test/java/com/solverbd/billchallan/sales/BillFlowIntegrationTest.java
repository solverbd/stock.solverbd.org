package com.solverbd.billchallan.sales;

import com.fasterxml.jackson.databind.JsonNode;
import com.solverbd.billchallan.common.IntegrationTest;
import org.junit.jupiter.api.Test;
import org.springframework.mock.web.MockMultipartFile;

import java.util.List;
import java.util.Map;

import static org.assertj.core.api.Assertions.assertThat;

class BillFlowIntegrationTest extends IntegrationTest {

    @Test
    void billWithWorkOrderFileCreatesWorkOrderAndAutoChallanAndDeductsStock() throws Exception {
        var party = createParty(unique("F"), "Flow Factory", "FACTORY");
        var product = createProduct(unique("PRD"), "Flow Bolt", 50, 30, 40);

        var created = createBill(party.get("id").asLong(), product.get("id").asLong(), 10, 50, true);
        long billId = created.get("id").asLong();

        assertThat(created.get("billNo").asText()).startsWith("BILL-");
        assertThat(created.get("status").asText()).isEqualTo("UNPAID");
        assertThat(created.get("totalAmount").decimalValue()).isEqualByComparingTo("500");
        assertThat(created.get("dueAmount").decimalValue()).isEqualByComparingTo("500");
        // Work order created on the same page with the uploaded file, and auto challan generated
        assertThat(created.get("workOrderId").isMissingNode() || created.get("workOrderId").isNull()).isFalse();
        assertThat(created.get("workOrderNo").asText()).startsWith("WO-");
        assertThat(created.get("workOrderFileName").asText()).isEqualTo("work-order.pdf");
        assertThat(created.get("challanId").isNull()).isFalse();
        assertThat(created.get("challanNo").asText()).startsWith("CHN-");

        // Stock deducted
        var afterProduct = read(getJson("/api/products/" + product.get("id").asLong()));
        assertThat(afterProduct.get("stockQty").decimalValue()).isEqualByComparingTo("30");
    }

    @Test
    void billRejectedWhenStockIsInsufficient() throws Exception {
        var party = createParty(unique("F"), "Stock Check Client", "CLIENT");
        var product = createProduct(unique("PRD"), "Low Stock Item", 20, 10, 3);

        var data = Map.of("partyId", party.get("id").asLong(), "billType", "GENERAL", "vatType", "NONE",
                "items", List.of(Map.of("productId", product.get("id").asLong(), "description", "Too many",
                        "quantity", 10, "unitPrice", 20, "discount", 0)));
        var result = postMultipart("/api/bills", data, null);

        assertThat(result.getResponse().getStatus()).isEqualTo(400);
        assertThat(read(result).get("code").asText()).isEqualTo("INSUFFICIENT_STOCK");
        // Stock untouched
        assertThat(read(getJson("/api/products/" + product.get("id").asLong())).get("stockQty").decimalValue())
                .isEqualByComparingTo("3");
    }

    @Test
    void lockedBillCannotBeEditedUntilUnlocked() throws Exception {
        var party = createParty(unique("F"), "Lock Party", "FACTORY");
        var product = createProduct(unique("PRD"), "Lock Product", 100, 60, 20);
        var bill = createBill(party.get("id").asLong(), product.get("id").asLong(), 2, 100, false);
        long billId = bill.get("id").asLong();

        // Lock the bill
        var lockResult = mockMvc.perform(org.springframework.test.web.servlet.request.MockMvcRequestBuilders
                .post("/api/bills/" + billId + "/lock").with(superAdmin())
                .with(org.springframework.security.test.web.servlet.request.SecurityMockMvcRequestPostProcessors.csrf())).andReturn();
        assertThat(read(lockResult).get("locked").asBoolean()).isTrue();

        // Try to edit -> rejected with BILL_LOCKED
        var updateData = Map.of("partyId", party.get("id").asLong(), "billType", "GENERAL", "vatType", "NONE",
                "items", List.of(Map.of("productId", product.get("id").asLong(), "description", "x",
                        "quantity", 1, "unitPrice", 100, "discount", 0)));
        var updateResult = putMultipart("/api/bills/" + billId, updateData, null);
        assertThat(updateResult.getResponse().getStatus()).isEqualTo(400);
        assertThat(read(updateResult).get("code").asText()).isEqualTo("BILL_LOCKED");

        // Unlock (Super Admin has bills.unlock) and edit again -> ok
        mockMvc.perform(org.springframework.test.web.servlet.request.MockMvcRequestBuilders
                .post("/api/bills/" + billId + "/unlock").with(superAdmin())
                .with(org.springframework.security.test.web.servlet.request.SecurityMockMvcRequestPostProcessors.csrf())).andReturn();
        var editAgain = putMultipart("/api/bills/" + billId, updateData, null);
        assertThat(editAgain.getResponse().getStatus()).isEqualTo(200);
        assertThat(read(editAgain).get("totalAmount").decimalValue()).isEqualByComparingTo("100");
    }

    @Test
    void cancellingBillRestoresStockAndCancelsChallan() throws Exception {
        var party = createParty(unique("F"), "Cancel Party", "FACTORY");
        var product = createProduct(unique("PRD"), "Cancel Product", 75, 40, 25);
        var bill = createBill(party.get("id").asLong(), product.get("id").asLong(), 5, 75, false);
        long billId = bill.get("id").asLong();
        long challanId = bill.get("challanId").asLong();

        assertThat(read(getJson("/api/products/" + product.get("id").asLong())).get("stockQty").decimalValue())
                .isEqualByComparingTo("20");

        var cancelResult = mockMvc.perform(org.springframework.test.web.servlet.request.MockMvcRequestBuilders
                .post("/api/bills/" + billId + "/cancel").with(superAdmin())
                .with(org.springframework.security.test.web.servlet.request.SecurityMockMvcRequestPostProcessors.csrf())).andReturn();
        assertThat(cancelResult.getResponse().getStatus()).isEqualTo(200);

        // Stock restored
        assertThat(read(getJson("/api/products/" + product.get("id").asLong())).get("stockQty").decimalValue())
                .isEqualByComparingTo("25");
        // Bill no longer in active list
        var billAfter = read(getJson("/api/bills/" + billId));
        assertThat(billAfter.get("status").asText()).isEqualTo("CANCELLED");
        // Challan cancelled
        var challan = read(getJson("/api/bills/challans/" + challanId));
        assertThat(challan.get("status").asText()).isEqualTo("CANCELLED");
    }

    @Test
    void billWithVatAndAitComputesTotalsCorrectly() throws Exception {
        var party = createParty(unique("F"), "VAT Party", "FACTORY");
        var product = createProduct(unique("PRD"), "VAT Product", 200, 120, 30);

        var data = Map.of(
                "partyId", party.get("id").asLong(), "billType", "SERVICE", "vatType", "VAT_AIT",
                "vatPercent", 5, "aitPercent", 2,
                "items", List.of(Map.of("productId", product.get("id").asLong(), "description", "Service line",
                        "quantity", 10, "unitPrice", 200, "discount", 100)));
        var result = postMultipart("/api/bills", data, null);
        assertThat(result.getResponse().getStatus()).isEqualTo(201);
        var bill = read(result);

        // subtotal 2000, discount 100, net 1900, vat 95, ait 38, total 1957
        assertThat(bill.get("subtotal").decimalValue()).isEqualByComparingTo("2000");
        assertThat(bill.get("discount").decimalValue()).isEqualByComparingTo("100");
        assertThat(bill.get("vatAmount").decimalValue()).isEqualByComparingTo("95");
        assertThat(bill.get("aitAmount").decimalValue()).isEqualByComparingTo("38");
        assertThat(bill.get("totalAmount").decimalValue()).isEqualByComparingTo("1957");
    }

    @Test
    void manualAmountLineWithoutProductIsAllowed() throws Exception {
        var party = createParty(unique("F"), "Manual Party", "FACTORY");
        var data = Map.of(
                "partyId", party.get("id").asLong(), "billType", "REPAIR", "vatType", "NONE",
                "items", List.of(Map.of("description", "Manual labour charge", "unit", "JOB",
                        "quantity", 2, "unitPrice", 1250.50, "discount", 0)));
        var result = postMultipart("/api/bills", data, null);
        assertThat(result.getResponse().getStatus()).isEqualTo(201);
        var bill = read(result);
        assertThat(bill.get("totalAmount").decimalValue()).isEqualByComparingTo("2501.00");
        assertThat(bill.get("items").get(0).get("description").asText()).isEqualTo("Manual labour charge");
    }

    @Test
    void billValidationRejectsEmptyItems() throws Exception {
        var party = createParty(unique("F"), "Empty Items Party", "FACTORY");
        var data = Map.of("partyId", party.get("id").asLong(), "billType", "GENERAL", "vatType", "NONE", "items", List.of());
        var result = postMultipart("/api/bills", data, null);
        assertThat(result.getResponse().getStatus()).isEqualTo(400);
        assertThat(read(result).get("code").asText()).isEqualTo("VALIDATION_FAILED");
    }

    @Test
    void billCreationRequiresWorkOrderFileOnlyWhenNoExistingWorkOrder() throws Exception {
        var party = createParty(unique("F"), "WO Party", "FACTORY");
        var product = createProduct(unique("PRD"), "WO Product", 10, 5, 100);

        // Create a standalone work order with a file
        var woData = Map.of("partyId", party.get("id").asLong(), "title", "Standalone WO", "status", "OPEN");
        var woResult = postMultipart("/api/work-orders", woData, pdfFile());
        assertThat(woResult.getResponse().getStatus()).isEqualTo(201);
        long woId = read(woResult).get("id").asLong();

        // Bill linked to existing work order, no new file needed
        var data = Map.of("partyId", party.get("id").asLong(), "workOrderId", woId, "billType", "GENERAL",
                "vatType", "NONE", "items", List.of(Map.of("productId", product.get("id").asLong(),
                        "description", "Linked", "quantity", 1, "unitPrice", 10, "discount", 0)));
        var result = postMultipart("/api/bills", data, null);
        assertThat(result.getResponse().getStatus()).isEqualTo(201);
        assertThat(read(result).get("workOrderId").asLong()).isEqualTo(woId);
    }
}
