package com.solverbd.billchallan.product;

import com.solverbd.billchallan.common.IntegrationTest;
import org.junit.jupiter.api.Test;

import java.util.Map;

import static org.assertj.core.api.Assertions.assertThat;

class ProductIntegrationTest extends IntegrationTest {

    @Test
    void duplicateProductCodeIsRejected() throws Exception {
        createProduct("DUP-P-1", "Dupe One", 10, 5, 1);
        var body = new java.util.LinkedHashMap<String, Object>();
        body.put("code", "DUP-P-1");
        body.put("name", "Dupe Two");
        body.put("unit", "PCS");
        body.put("purchasePrice", 5);
        body.put("salePrice", 10);
        body.put("stockQty", 1);
        body.put("reorderLevel", 0);
        body.put("active", true);
        var result = postJson("/api/products", body);
        assertThat(result.getResponse().getStatus()).isEqualTo(400);
    }

    @Test
    void stockAdjustmentInOutAndSet() throws Exception {
        var p = createProduct("ADJ-P-1", "Adjustable", 10, 5, 10);
        long id = p.get("id").asLong();

        var in = postJson("/api/products/stock-adjustments",
                Map.of("productId", id, "movementType", "IN", "quantity", 5, "note", "Restock"));
        assertThat(in.getResponse().getStatus()).isEqualTo(200);
        assertThat(read(getJson("/api/products/" + id)).get("stockQty").decimalValue()).isEqualByComparingTo("15");

        var out = postJson("/api/products/stock-adjustments",
                Map.of("productId", id, "movementType", "OUT", "quantity", 3, "note", "Damaged"));
        assertThat(out.getResponse().getStatus()).isEqualTo(200);
        assertThat(read(getJson("/api/products/" + id)).get("stockQty").decimalValue()).isEqualByComparingTo("12");

        var set = postJson("/api/products/stock-adjustments",
                Map.of("productId", id, "movementType", "ADJUST", "quantity", 20, "note", "Physical count"));
        assertThat(set.getResponse().getStatus()).isEqualTo(200);
        assertThat(read(getJson("/api/products/" + id)).get("stockQty").decimalValue()).isEqualByComparingTo("20");

        // OUT beyond stock is rejected
        var tooMuch = postJson("/api/products/stock-adjustments",
                Map.of("productId", id, "movementType", "OUT", "quantity", 100));
        assertThat(tooMuch.getResponse().getStatus()).isEqualTo(400);
        assertThat(read(getJson("/api/products/" + id)).get("stockQty").decimalValue()).isEqualByComparingTo("20");
    }

    @Test
    void directStockEditOnUpdateIsRejectedAndLowStockFlagWorks() throws Exception {
        var p = createProduct("LOW-P-1", "Low Stock Item", 10, 5, 2);
        long id = p.get("id").asLong();
        var readProduct = read(getJson("/api/products/" + id));
        assertThat(readProduct.get("lowStock").asBoolean()).isTrue();

        var body = new java.util.LinkedHashMap<String, Object>();
        body.put("code", "LOW-P-1");
        body.put("name", "Low Stock Item");
        body.put("unit", "PCS");
        body.put("purchasePrice", 5);
        body.put("salePrice", 10);
        body.put("stockQty", 50);   // attempt to change stock directly
        body.put("reorderLevel", 5);
        body.put("active", true);
        var result = putJson("/api/products/" + id, body);
        assertThat(result.getResponse().getStatus()).isEqualTo(400);
    }
}
