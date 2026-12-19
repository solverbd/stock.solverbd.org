package com.solverbd.billchallan.security;

import org.springframework.security.core.Authentication;
import org.springframework.security.core.context.SecurityContextHolder;
import org.springframework.stereotype.Component;

import java.util.Optional;

@Component
public class CurrentUser {

    public Optional<AppUserPrincipal> principal() {
        Authentication auth = SecurityContextHolder.getContext().getAuthentication();
        if (auth == null || !auth.isAuthenticated()) {
            return Optional.empty();
        }
        if (auth.getPrincipal() instanceof AppUserPrincipal p) {
            return Optional.of(p);
        }
        return Optional.empty();
    }

    public Long id() {
        return principal().map(AppUserPrincipal::getId).orElse(null);
    }

    public String username() {
        return principal().map(AppUserPrincipal::getUsername).orElse("system");
    }

    public boolean hasPermission(String code) {
        return principal().map(p -> p.getAuthorities().stream().anyMatch(a -> a.getAuthority().equals(code))).orElse(false);
    }

    public boolean isSuperAdmin() {
        return principal().map(AppUserPrincipal::isSuperAdmin).orElse(false);
    }

    public String getPrincipalRoleCode() {
        return principal().map(AppUserPrincipal::getRoleCode).orElse(null);
    }
}
