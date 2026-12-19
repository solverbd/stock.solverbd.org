package com.solverbd.billchallan.common;

import com.fasterxml.jackson.databind.JsonNode;
import com.fasterxml.jackson.databind.ObjectMapper;
import org.junit.jupiter.api.BeforeEach;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.boot.test.autoconfigure.web.servlet.AutoConfigureMockMvc;
import org.springframework.boot.test.context.SpringBootTest;
import org.springframework.http.MediaType;
import org.springframework.mock.web.MockMultipartFile;
import org.springframework.security.core.userdetails.UserDetails;
import org.springframework.security.test.web.servlet.request.SecurityMockMvcRequestPostProcessors;
import org.springframework.test.context.ActiveProfiles;
import org.springframework.test.web.servlet.MockMvc;
import org.springframework.test.web.servlet.MvcResult;
import org.springframework.test.web.servlet.request.RequestPostProcessor;

import java.util.Map;
import java.util.UUID;

import static org.springframework.security.test.web.servlet.request.SecurityMockMvcRequestPostProcessors.csrf;
import static org.springframework.security.test.web.servlet.request.SecurityMockMvcRequestPostProcessors.user;
import static org.springframework.test.web.servlet.request.MockMvcRequestBuilders.get;
import static org.springframework.test.web.servlet.request.MockMvcRequestBuilders.multipart;
import static org.springframework.test.web.servlet.request.MockMvcRequestBuilders.post;

/**
 * Base class for full-stack integration tests on the in-memory H2 test profile.
 * The Super Admin user is seeded by DataInitializer and loaded through the real
 * {@link com.solverbd.billchallan.security.AppUserDetailsService} so permission
 * authorities match production exactly.
 */
@SpringBootTest
@AutoConfigureMockMvc
@ActiveProfiles("test")
public abstract class IntegrationTest {

    @Autowired protected MockMvc mockMvc;
    @Autowired protected ObjectMapper objectMapper;
    @Autowired private com.solverbd.billchallan.security.AppUserDetailsService userDetailsService;

    protected static final String SUPER_ADMIN = "superadmin";

    private UserDetails superAdminDetails;

    @BeforeEach
    void loadSuperAdmin() {
        superAdminDetails = userDetailsService.loadUserByUsername(SUPER_ADMIN);
    }

    protected RequestPostProcessor superAdmin() {
        return user(superAdminDetails);
    }

    /** Request post-processor for a principal with a custom subset of authorities. */
    protected RequestPostProcessor withAuthorities(String... authorities) {
        return user(SUPER_ADMIN).authorities(java.util.Arrays.stream(authorities)
                .map(a -> (org.springframework.security.core.GrantedAuthority) () -> a).toArray(org.springframework.security.core.GrantedAuthority[]::new));
    }

    protected JsonNode read(MvcResult result) throws Exception {
        return objectMapper.readTree(result.getResponse().getContentAsString());
    }

    protected MvcResult getJson(String url) throws Exception {
        return mockMvc.perform(get(url).with(superAdmin())).andReturn();
    }

    protected MvcResult getJsonAnon(String url) throws Exception {
        return mockMvc.perform(get(url)).andReturn();
    }

    protected MvcResult postJson(String url, Object body) throws Exception {
        return mockMvc.perform(post(url).with(superAdmin()).with(csrf())
                        .contentType(MediaType.APPLICATION_JSON)
                        .content(objectMapper.writeValueAsString(body)))
                .andReturn();
    }

    protected MvcResult putJson(String url, Object body) throws Exception {
        return mockMvc.perform(org.springframework.test.web.servlet.request.MockMvcRequestBuilders.put(url)
                        .with(superAdmin()).with(csrf())
                        .contentType(MediaType.APPLICATION_JSON)
                        .content(objectMapper.writeValueAsString(body)))
                .andReturn();
    }

    protected MvcResult postMultipart(String url, Object jsonPart, MockMultipartFile file) throws Exception {
        return multipartCall(org.springframework.test.web.servlet.request.MockMvcRequestBuilders.multipart(url), jsonPart, file);
    }

    protected MvcResult putMultipart(String url, Object jsonPart, MockMultipartFile file) throws Exception {
        return multipartCall(org.springframework.test.web.servlet.request.MockMvcRequestBuilders
                .multipart(org.springframework.http.HttpMethod.PUT, url), jsonPart, file);
    }

    private MvcResult multipartCall(org.springframework.test.web.servlet.request.MockMultipartHttpServletRequestBuilder builder,
                                    Object jsonPart, MockMultipartFile file) throws Exception {
        builder.file(new MockMultipartFile("data", "", "application/json", objectMapper.writeValueAsBytes(jsonPart)));
        if (file != null) {
            builder.file(file);
        }
        return mockMvc.perform(builder.with(superAdmin()).with(csrf())).andReturn();
    }

    protected MockMultipartFile pdfFile() {
        return new MockMultipartFile("file", "work-order.pdf", "application/pdf", "%PDF-1.4 test".getBytes());
    }

    // ---------- Fixture helpers ----------

    protected static String unique(String prefix) {
        return prefix + "-" + UUID.randomUUID().toString().substring(0, 6).toUpperCase();
    }

    protected JsonNode createParty(String code, String name, String type) throws Exception {
        var body = new java.util.LinkedHashMap<String, Object>();
        body.put("code", code);
        body.put("name", name);
        body.put("partyType", type);
        body.put("contactPerson", "Contact");
        body.put("phone", "01700000000");
        body.put("email", code.toLowerCase().replaceAll("[^a-z0-9]", "") + "@example.com");
        body.put("address", "Dhaka");
        body.put("district", "Dhaka");
        body.put("groupName", "Test");
        body.put("openingBalance", 0);
        body.put("active", true);
        MvcResult r = postJson("/api/parties", body);
        if (r.getResponse().getStatus() != 201) {
            throw new IllegalStateException("Party creation failed: " + r.getResponse().getContentAsString());
        }
        return read(r);
    }

    protected JsonNode createProduct(String code, String name, double salePrice, double purchasePrice, double stock) throws Exception {
        var body = new java.util.LinkedHashMap<String, Object>();
        body.put("code", code);
        body.put("name", name);
        body.put("category", "Test");
        body.put("brand", "Solver");
        body.put("unit", "PCS");
        body.put("description", "Test product");
        body.put("purchasePrice", purchasePrice);
        body.put("salePrice", salePrice);
        body.put("stockQty", stock);
        body.put("reorderLevel", 5);
        body.put("active", true);
        MvcResult r = postJson("/api/products", body);
        if (r.getResponse().getStatus() != 201) {
            throw new IllegalStateException("Product creation failed: " + r.getResponse().getContentAsString());
        }
        return read(r);
    }

    protected JsonNode createBill(long partyId, long productId, int quantity, double unitPrice, boolean withFile) throws Exception {
        var data = Map.of(
                "partyId", partyId,
                "billType", "GENERAL",
                "workOrderTitle", "Work order test",
                "vatType", "NONE",
                "vatPercent", 0,
                "aitPercent", 0,
                "items", java.util.List.of(Map.of(
                        "productId", productId, "description", "Line item", "unit", "PCS",
                        "quantity", quantity, "unitPrice", unitPrice, "discount", 0)));
        MvcResult r = postMultipart("/api/bills", data, withFile ? pdfFile() : null);
        if (r.getResponse().getStatus() != 201) {
            throw new IllegalStateException("Bill creation failed: " + r.getResponse().getContentAsString());
        }
        return read(r);
    }
}
