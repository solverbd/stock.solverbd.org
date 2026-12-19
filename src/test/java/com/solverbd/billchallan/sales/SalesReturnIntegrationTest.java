package com.solverbd.billchallan.sales;

import com.solverbd.billchallan.common.IntegrationTest;
import org.junit.jupiter.api.Test;

import java.util.List;
import java.util.Map;

import static org.assertj.core.api.Assertions.assertThat;

class SalesReturnIntegrationTest extends IntegrationTest {

    @Test
    void salesReturnRestoresStockAndCancelDeductsItAgain() throws Exception {
        var party = createParty(unique("F"), "Return Party", "FACTORY");
        var product = createProduct(unique("PRD"), "Return Product", 80, 50, 30);
        long productId = product.get("id").asLong();
        var bill = createBill(party.get("id").asLong(), productId, 10, 80, false);

        // Stock 30 -> 20 after bill
        assertThat(read(getJson("/api/products/" + productId)).get("stockQty").decimalValue()).isEqualByComparingTo("20");

        var result = postJson("/api/sales-returns", Map.of(
                "partyId", party.get("id").asLong(), "billId", bill.get("id").asLong(),
                "refundMethod", "CREDIT_NOTE", "reason", "Damaged",
                "items", List.of(Map.of("productId", productId, "quantity", 4, "unitPrice", 80))));
        assertThat(result.getResponse().getStatus()).isEqualTo(201);
        var salesReturn = read(result);
        assertThat(salesReturn.get("returnNo").asText()).startsWith("SR-");
        assertThat(salesReturn.get("totalAmount").decimalValue()).isEqualByComparingTo("320");

        // Stock 20 -> 24
        assertThat(read(getJson("/api/products/" + productId)).get("stockQty").decimalValue()).isEqualByComparingTo("24");

        // Cancel return -> stock back to 20
        mockMvc.perform(org.springframework.test.web.servlet.request.MockMvcRequestBuilders
                .post("/api/sales-returns/" + salesReturn.get("id").asLong() + "/cancel").with(superAdmin())
                .with(org.springframework.security.test.web.servlet.request.SecurityMockMvcRequestPostProcessors.csrf())).andReturn();
        assertThat(read(getJson("/api/products/" + productId)).get("stockQty").decimalValue()).isEqualByComparingTo("20");
    }
}
