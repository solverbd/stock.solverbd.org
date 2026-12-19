package com.solverbd.billchallan.security;

import com.solverbd.billchallan.common.IntegrationTest;
import org.junit.jupiter.api.Test;

import java.util.Map;

import static org.assertj.core.api.Assertions.assertThat;

class SecurityRulesIntegrationTest extends IntegrationTest {

    @Test
    void duplicateEmailOrUsernameIsRejected() throws Exception {
        var body = new java.util.HashMap<String, Object>(Map.of(
                "fullName", "Dup User", "username", "dupuser1", "email", "dup1@example.com",
                "userCode", "USR-DUP1", "roleId", 2, "password", "Password@123", "active", true));
        var first = postJson("/api/users", body);
        assertThat(first.getResponse().getStatus()).isEqualTo(201);

        // Same username, different email
        var body2 = new java.util.HashMap<>(body);
        body2.put("email", "dup2@example.com");
        body2.put("userCode", "USR-DUP2");
        var second = postJson("/api/users", body2);
        assertThat(second.getResponse().getStatus()).isEqualTo(400);

        // Same email, different username
        var body3 = new java.util.HashMap<>(body);
        body3.put("username", "dupuser2");
        body3.put("userCode", "USR-DUP3");
        var third = postJson("/api/users", body3);
        assertThat(third.getResponse().getStatus()).isEqualTo(400);
    }

    @Test
    void nonSuperAdminCannotGrantUnlockPermission() throws Exception {
        // Try to grant bills.unlock (permission id 12) to Operator role (id 3) as a non-super-admin
        var body = Map.of("permissionIds", java.util.List.of(1L, 12L));
        var result = mockMvc.perform(org.springframework.test.web.servlet.request.MockMvcRequestBuilders
                .put("/api/roles/3/permissions")
                .with(withAuthorities("roles.manage", "ROLE_ADMIN"))
                .with(org.springframework.security.test.web.servlet.request.SecurityMockMvcRequestPostProcessors.csrf())
                .contentType(org.springframework.http.MediaType.APPLICATION_JSON)
                .content(objectMapper.writeValueAsString(body))).andReturn();
        assertThat(result.getResponse().getStatus()).isEqualTo(400);
        assertThat(read(result).get("message").asText()).contains("Super Admin");
    }

    @Test
    void everyPageRendersForSuperAdmin() throws Exception {
        String[] pages = {"/dashboard", "/parties", "/suppliers", "/products", "/parcels", "/parcel-returns",
                "/quotations", "/quotations/new", "/work-orders", "/bills", "/bills/new", "/challans",
                "/money-receipts", "/money-receipts/new", "/sales-returns", "/reports", "/settings",
                "/settings/authorities", "/settings/audit", "/users", "/roles", "/profile"};
        for (String page : pages) {
            var r = getJson(page);
            assertThat(r.getResponse().getStatus()).as("page %s", page).isEqualTo(200);
        }
    }
}
