package com.solverbd.billchallan.report;

import com.solverbd.billchallan.common.IntegrationTest;
import org.junit.jupiter.api.Test;

import java.time.LocalDate;
import java.util.List;
import java.util.Map;

import static org.assertj.core.api.Assertions.assertThat;

class ReportIntegrationTest extends IntegrationTest {

    @Test
    void salesAndPendingAndLedgerReportsReflectTransactions() throws Exception {
        var party = createParty(unique("F"), "Report Party", "FACTORY");
        long partyId = party.get("id").asLong();
        var product = createProduct(unique("PRD"), "Report Product", 250, 150, 100);
        long productId = product.get("id").asLong();
        String today = LocalDate.now().toString();

        var bill = createBill(partyId, productId, 4, 250, false);
        long billId = bill.get("id").asLong();

        // Receipt allocating 400 to the bill
        postJson("/api/money-receipts", Map.of(
                "partyId", partyId, "amount", 400, "paymentMethod", "CASH",
                "allocations", List.of(Map.of("billId", billId, "amount", 400))));

        // Sales report contains the bill
        var sales = read(getJson("/api/reports/sales?from=" + today + "&to=" + today + "&partyId=" + partyId));
        assertThat(sales.size()).isEqualTo(1);
        assertThat(sales.get(0).get("billNo").asText()).isEqualTo(bill.get("billNo").asText());
        assertThat(sales.get(0).get("totalAmount").decimalValue()).isEqualByComparingTo("1000");

        // Pending report: due = 600
        var pending = read(getJson("/api/reports/pending?partyId=" + partyId));
        assertThat(pending.size()).isEqualTo(1);
        assertThat(pending.get(0).get("dueAmount").decimalValue()).isEqualByComparingTo("600");

        // Party ledger: opening 0, debit 1000, credit 400, closing 600
        var ledger = read(getJson("/api/reports/party-ledger/" + partyId + "?from=" + today + "&to=" + today));
        assertThat(ledger.get("openingBalance").decimalValue()).isEqualByComparingTo("0");
        assertThat(ledger.get("totalDebit").decimalValue()).isEqualByComparingTo("1000");
        assertThat(ledger.get("totalCredit").decimalValue()).isEqualByComparingTo("400");
        assertThat(ledger.get("closingBalance").decimalValue()).isEqualByComparingTo("600");
        assertThat(ledger.get("rows").size()).isEqualTo(2);
    }

    @Test
    void stockReportAndProfitReportProduceRows() throws Exception {
        var party = createParty(unique("F"), "Profit Party", "FACTORY");
        var product = createProduct(unique("PRD"), "Profit Product", 300, 100, 20);
        createBill(party.get("id").asLong(), product.get("id").asLong(), 2, 300, false);

        var stock = read(getJson("/api/reports/stock"));
        boolean found = false;
        for (var row : stock) {
            if (row.get("code").asText().equals(product.get("code").asText())) {
                found = true;
                assertThat(row.get("stockQty").decimalValue()).isEqualByComparingTo("18");
                assertThat(row.get("stockValue").decimalValue()).isEqualByComparingTo("1800");
            }
        }
        assertThat(found).isTrue();

        String today = LocalDate.now().toString();
        var profit = read(getJson("/api/reports/profit?from=" + today + "&to=" + today));
        assertThat(profit.get("rows").size()).isGreaterThan(0);
        assertThat(profit.get("totalRevenue").decimalValue()).isGreaterThan(java.math.BigDecimal.ZERO);
        assertThat(profit.get("totalProfit").decimalValue()).isGreaterThan(java.math.BigDecimal.ZERO);
    }

    @Test
    void vatReportListsVatBillsWithPendingAndSettledStatus() throws Exception {
        var party = createParty(unique("F"), "VAT Report Party", "FACTORY");
        var product = createProduct(unique("PRD"), "VAT Report Product", 100, 60, 100);
        var data = Map.of("partyId", party.get("id").asLong(), "billType", "GENERAL", "vatType", "VAT_ON_TOTAL",
                "vatPercent", 5, "items", List.of(Map.of("productId", product.get("id").asLong(),
                        "description", "VAT line", "quantity", 10, "unitPrice", 100, "discount", 0)));
        var bill = read(postMultipart("/api/bills", data, null));
        long billId = bill.get("id").asLong();
        String today = LocalDate.now().toString();

        var vatPending = read(getJson("/api/reports/vat?from=" + today + "&to=" + today + "&vatStatus=0"));
        boolean foundPending = false;
        for (var row : vatPending) {
            if (row.get("documentNo").asText().equals(bill.get("billNo").asText())) {
                foundPending = true;
                assertThat(row.get("vatAmount").decimalValue()).isEqualByComparingTo("50");
                assertThat(row.get("vatStatus").asText()).isEqualTo("0");
            }
        }
        assertThat(foundPending).isTrue();

        // Settle the bill -> VAT row moves to status 1
        postJson("/api/money-receipts", Map.of("partyId", party.get("id").asLong(), "amount", 1050,
                "paymentMethod", "CASH", "allocations", List.of(Map.of("billId", billId, "amount", 1050))));
        var vatSettled = read(getJson("/api/reports/vat?from=" + today + "&to=" + today + "&vatStatus=1"));
        assertThat(vatSettled.toString()).contains(bill.get("billNo").asText());
    }
}
