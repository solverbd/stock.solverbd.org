package com.solverbd.billchallan.web;

import com.solverbd.billchallan.common.IntegrationTest;
import org.junit.jupiter.api.Test;

import static org.assertj.core.api.Assertions.assertThat;
import static org.springframework.test.web.servlet.request.MockMvcRequestBuilders.get;
import static org.springframework.test.web.servlet.request.MockMvcRequestBuilders.post;
import static org.springframework.test.web.servlet.result.MockMvcResultMatchers.status;
import static org.springframework.security.test.web.servlet.request.SecurityMockMvcRequestPostProcessors.csrf;

class SecurityIntegrationTest extends IntegrationTest {

    @Test
    void unauthenticatedPageRequestRedirectsToLogin() throws Exception {
        mockMvc.perform(get("/dashboard"))
                .andExpect(status().is3xxRedirection())
                .andExpect(result -> assertThat(result.getResponse().getRedirectedUrl()).contains("/login"));
    }

    @Test
    void unauthenticatedApiRequestReturns401Json() throws Exception {
        mockMvc.perform(get("/api/dashboard/overview"))
                .andExpect(status().isUnauthorized());
    }

    @Test
    void loginPageIsPublic() throws Exception {
        mockMvc.perform(get("/login")).andExpect(status().isOk());
    }

    @Test
    void authenticatedSuperAdminCanRenderDashboard() throws Exception {
        mockMvc.perform(get("/dashboard").with(superAdmin())).andExpect(status().isOk());
    }

    @Test
    void apiWithoutPermissionIsForbidden() throws Exception {
        mockMvc.perform(get("/api/users").with(withAuthorities("dashboard.view")))
                .andExpect(status().isForbidden());
    }

    @Test
    void unlockRequiresUnlockPermission() throws Exception {
        // Create a bill so there is something to unlock
        var party = createParty(unique("P"), "Security Party", "CLIENT");
        var product = createProduct(unique("SP"), "Security Product", 100, 60, 10);
        var bill = createBill(party.get("id").asLong(), product.get("id").asLong(), 1, 100, false);
        long billId = bill.get("id").asLong();

        // Admin (bills.manage but not bills.unlock) cannot unlock
        mockMvc.perform(post("/api/bills/" + billId + "/unlock")
                        .with(withAuthorities("bills.manage")).with(csrf()))
                .andExpect(status().isForbidden());
    }

    @Test
    void billsApiRequiresBillsManagePermission() throws Exception {
        mockMvc.perform(get("/api/bills").with(withAuthorities("parties.manage")))
                .andExpect(status().isForbidden());
    }
}
