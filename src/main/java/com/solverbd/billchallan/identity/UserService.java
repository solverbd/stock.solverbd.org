package com.solverbd.billchallan.identity;

import com.solverbd.billchallan.common.exception.BusinessException;
import com.solverbd.billchallan.common.exception.NotFoundException;
import com.solverbd.billchallan.identity.dto.UserDtos.PasswordChangeRequest;
import com.solverbd.billchallan.identity.dto.UserDtos.UserRequest;
import com.solverbd.billchallan.identity.dto.UserDtos.UserResponse;
import com.solverbd.billchallan.security.CurrentUser;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.security.crypto.password.PasswordEncoder;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;

import java.time.LocalDateTime;
import java.util.Locale;

@Service
public class UserService {

    private final UserRepository userRepository;
    private final RoleRepository roleRepository;
    private final PasswordEncoder passwordEncoder;
    private final CurrentUser currentUser;

    public UserService(UserRepository userRepository, RoleRepository roleRepository,
                       PasswordEncoder passwordEncoder, CurrentUser currentUser) {
        this.userRepository = userRepository;
        this.roleRepository = roleRepository;
        this.passwordEncoder = passwordEncoder;
        this.currentUser = currentUser;
    }

    @Transactional(readOnly = true)
    public Page<User> search(String search, Long roleId, Boolean active, Pageable pageable) {
        return userRepository.search(blankToNull(search), roleId, active, pageable);
    }

    @Transactional(readOnly = true)
    public User get(Long id) {
        return userRepository.findWithRoleById(id).orElseThrow(() -> new NotFoundException("User not found"));
    }

    @Transactional
    public User create(UserRequest request) {
        validateUniqueness(request, null);
        if (request.password() == null || request.password().isBlank()) {
            throw new BusinessException("VALIDATION_FAILED", "Password is required for a new user.");
        }
        if (request.password().length() < 8) {
            throw new BusinessException("VALIDATION_FAILED", "Password must be at least 8 characters.");
        }
        Role role = roleRepository.findById(request.roleId()).orElseThrow(() -> new BusinessException("Role not found."));
        if ("SUPER_ADMIN".equals(role.getCode()) && !currentUser.isSuperAdmin()) {
            throw new BusinessException("FORBIDDEN", "Only a Super Admin can assign the Super Admin role.");
        }
        User user = new User();
        apply(user, request, role);
        user.setPasswordHash(passwordEncoder.encode(request.password()));
        user.setMustChangePassword(false);
        return userRepository.save(user);
    }

    @Transactional
    public User update(Long id, UserRequest request) {
        User user = get(id);
        validateUniqueness(request, id);
        Role role = roleRepository.findById(request.roleId()).orElseThrow(() -> new BusinessException("Role not found."));
        if ("SUPER_ADMIN".equals(user.getRole().getCode()) && !"SUPER_ADMIN".equals(role.getCode()) && !currentUser.isSuperAdmin()) {
            throw new BusinessException("FORBIDDEN", "Only a Super Admin can change a Super Admin's role.");
        }
        if ("SUPER_ADMIN".equals(currentUser.getPrincipalRoleCode()) && user.getId().equals(currentUser.id())
                && !"SUPER_ADMIN".equals(role.getCode())) {
            throw new BusinessException("BUSINESS_RULE_VIOLATION", "You cannot remove your own Super Admin role.");
        }
        apply(user, request, role);
        if (request.password() != null && !request.password().isBlank()) {
            if (request.password().length() < 8) {
                throw new BusinessException("VALIDATION_FAILED", "Password must be at least 8 characters.");
            }
            user.setPasswordHash(passwordEncoder.encode(request.password()));
        }
        return userRepository.save(user);
    }

    @Transactional
    public void toggleActive(Long id) {
        User user = get(id);
        if (user.getId().equals(currentUser.id())) {
            throw new BusinessException("BUSINESS_RULE_VIOLATION", "You cannot deactivate your own account.");
        }
        if ("SUPER_ADMIN".equals(user.getRole().getCode()) && !currentUser.isSuperAdmin()) {
            throw new BusinessException("FORBIDDEN", "Only a Super Admin can deactivate a Super Admin.");
        }
        user.setIsActive(!Boolean.TRUE.equals(user.getIsActive()));
        userRepository.save(user);
    }

    @Transactional
    public String resetPassword(Long id) {
        User user = get(id);
        String temp = "Tmp@" + (100000 + (int) (Math.random() * 899999));
        user.setPasswordHash(passwordEncoder.encode(temp));
        user.setMustChangePassword(true);
        userRepository.save(user);
        return temp;
    }

    @Transactional
    public void changeOwnPassword(String username, PasswordChangeRequest request) {
        User user = userRepository.findByUsernameIgnoreCase(username)
                .orElseThrow(() -> new NotFoundException("User not found"));
        if (!passwordEncoder.matches(request.currentPassword(), user.getPasswordHash())) {
            throw new BusinessException("VALIDATION_FAILED", "Current password is incorrect.");
        }
        if (!request.newPassword().equals(request.confirmPassword())) {
            throw new BusinessException("VALIDATION_FAILED", "New password and confirmation do not match.");
        }
        user.setPasswordHash(passwordEncoder.encode(request.newPassword()));
        user.setMustChangePassword(false);
        userRepository.save(user);
    }

    @Transactional
    public void markLogin(Long userId) {
        userRepository.findById(userId).ifPresent(u -> {
            u.setLastLoginAt(LocalDateTime.now());
            userRepository.save(u);
        });
    }

    @Transactional(readOnly = true)
    public User findByUsername(String username) {
        return userRepository.findWithRoleByUsernameOrEmail(username, username)
                .orElseThrow(() -> new NotFoundException("User not found"));
    }

    public UserResponse toResponse(User u) {
        return new UserResponse(u.getId(), u.getUuid(), u.getFullName(), u.getUsername(), u.getEmail(), u.getUserCode(),
                u.getPhone(), u.getRole().getId(), u.getRole().getName(), u.getRole().getCode(),
                Boolean.TRUE.equals(u.getIsActive()), u.isMustChangePassword(), u.getLastLoginAt(), u.getCreatedAt());
    }

    private void apply(User user, UserRequest request, Role role) {
        user.setFullName(request.fullName().trim());
        user.setUsername(request.username().trim().toLowerCase(Locale.ROOT));
        user.setEmail(request.email().trim().toLowerCase(Locale.ROOT));
        user.setUserCode(request.userCode().trim().toUpperCase(Locale.ROOT));
        user.setPhone(blankToNull(request.phone()));
        user.setRole(role);
        user.setIsActive(request.active());
    }

    private void validateUniqueness(UserRequest request, Long id) {
        String username = request.username().trim();
        String email = request.email().trim();
        String userCode = request.userCode().trim();
        boolean usernameTaken = id == null ? userRepository.existsByUsernameIgnoreCase(username)
                : userRepository.existsByUsernameIgnoreCaseAndIdNot(username, id);
        if (usernameTaken) {
            throw new BusinessException("VALIDATION_FAILED", "Username is already taken.");
        }
        boolean emailTaken = id == null ? userRepository.existsByEmailIgnoreCase(email)
                : userRepository.existsByEmailIgnoreCaseAndIdNot(email, id);
        if (emailTaken) {
            throw new BusinessException("VALIDATION_FAILED", "Email is already registered.");
        }
        boolean codeTaken = id == null ? userRepository.existsByUserCodeIgnoreCase(userCode)
                : userRepository.existsByUserCodeIgnoreCaseAndIdNot(userCode, id);
        if (codeTaken) {
            throw new BusinessException("VALIDATION_FAILED", "User code is already in use.");
        }
    }

    private String blankToNull(String value) {
        return value == null || value.isBlank() ? null : value.trim();
    }
}
