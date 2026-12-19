package com.solverbd.billchallan.security;

import com.solverbd.billchallan.identity.User;
import org.springframework.security.core.GrantedAuthority;
import org.springframework.security.core.authority.SimpleGrantedAuthority;
import org.springframework.security.core.userdetails.UserDetails;

import java.util.ArrayList;
import java.util.Collection;
import java.util.List;

public class AppUserPrincipal implements UserDetails {

    private final Long id;
    private final String username;
    private final String password;
    private final String fullName;
    private final String userCode;
    private final String roleCode;
    private final RoleOption role;
    private final boolean active;
    private final boolean mustChangePassword;
    private final List<GrantedAuthority> authorities;

    public AppUserPrincipal(User user, List<String> permissionCodes) {
        this.id = user.getId();
        this.username = user.getUsername();
        this.password = user.getPasswordHash();
        this.fullName = user.getFullName();
        this.userCode = user.getUserCode();
        this.roleCode = user.getRole().getCode();
        this.role = new RoleOption(user.getRole().getId(), user.getRole().getName(), user.getRole().getCode());
        this.active = Boolean.TRUE.equals(user.getIsActive());
        this.mustChangePassword = user.isMustChangePassword();
        List<GrantedAuthority> auths = new ArrayList<>();
        auths.add(new SimpleGrantedAuthority("ROLE_" + this.roleCode));
        for (String p : permissionCodes) {
            auths.add(new SimpleGrantedAuthority(p));
        }
        this.authorities = List.copyOf(auths);
    }

    public Long getId() { return id; }
    public String getFullName() { return fullName; }
    public String getUserCode() { return userCode; }
    public String getRoleCode() { return roleCode; }
    public RoleOption getRole() { return role; }
    public boolean isMustChangePassword() { return mustChangePassword; }
    public boolean isSuperAdmin() { return "SUPER_ADMIN".equals(roleCode); }

    @Override public Collection<? extends GrantedAuthority> getAuthorities() { return authorities; }
    @Override public String getPassword() { return password; }
    @Override public String getUsername() { return username; }
    @Override public boolean isAccountNonExpired() { return true; }
    @Override public boolean isAccountNonLocked() { return true; }
    @Override public boolean isCredentialsNonExpired() { return !mustChangePassword; }
    @Override public boolean isEnabled() { return active; }

    public record RoleOption(Long id, String name, String code) {
    }
}
