package com.solverbd.billchallan.identity.dto;

import jakarta.validation.constraints.Email;
import jakarta.validation.constraints.NotBlank;
import jakarta.validation.constraints.NotNull;
import jakarta.validation.constraints.Pattern;
import jakarta.validation.constraints.Size;

import java.time.LocalDateTime;

public final class UserDtos {

    private UserDtos() {
    }

    public record UserRequest(
            @NotBlank(message = "Full name is required")
            @Size(max = 120, message = "Full name must be at most 120 characters")
            String fullName,

            @NotBlank(message = "Username is required")
            @Size(min = 3, max = 60, message = "Username must be 3-60 characters")
            @Pattern(regexp = "^[a-zA-Z0-9._-]+$", message = "Username may only contain letters, digits, dot, underscore or hyphen")
            String username,

            @NotBlank(message = "Email is required")
            @Email(message = "Enter a valid email address")
            @Size(max = 120)
            String email,

            @NotBlank(message = "User code is required")
            @Size(max = 40)
            @Pattern(regexp = "^[a-zA-Z0-9._-]+$", message = "User code may only contain letters, digits, dot, underscore or hyphen")
            String userCode,

            @Size(max = 30)
            String phone,

            @NotNull(message = "Role is required")
            Long roleId,

            @Size(max = 72, message = "Password must be at most 72 characters")
            String password,

            boolean active
    ) {
    }

    public record UserResponse(
            Long id,
            String uuid,
            String fullName,
            String username,
            String email,
            String userCode,
            String phone,
            Long roleId,
            String roleName,
            String roleCode,
            boolean active,
            boolean mustChangePassword,
            LocalDateTime lastLoginAt,
            LocalDateTime createdAt
    ) {
    }

    public record RoleResponse(Long id, String name, String code, String description, boolean active, long userCount, long permissionCount) {
    }

    public record RolePermissionsRequest(java.util.List<Long> permissionIds) {
    }

    public record PermissionResponse(Long id, String code, String name, String menuGroup, String description) {
    }

    public record PasswordChangeRequest(
            @NotBlank(message = "Current password is required") String currentPassword,
            @NotBlank(message = "New password is required")
            @Size(min = 8, max = 72, message = "New password must be 8-72 characters") String newPassword,
            @NotBlank(message = "Please confirm the new password") String confirmPassword
    ) {
    }
}
