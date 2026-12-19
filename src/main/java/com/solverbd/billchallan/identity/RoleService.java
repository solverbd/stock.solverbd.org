package com.solverbd.billchallan.identity;

import com.solverbd.billchallan.common.exception.BusinessException;
import com.solverbd.billchallan.common.exception.NotFoundException;
import com.solverbd.billchallan.identity.dto.UserDtos.PermissionResponse;
import com.solverbd.billchallan.identity.dto.UserDtos.RolePermissionsRequest;
import com.solverbd.billchallan.identity.dto.UserDtos.RoleResponse;
import com.solverbd.billchallan.security.CurrentUser;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;

import java.util.HashSet;
import java.util.List;
import java.util.Set;

@Service
public class RoleService {

    private final RoleRepository roleRepository;
    private final PermissionRepository permissionRepository;
    private final UserRepository userRepository;
    private final CurrentUser currentUser;

    public RoleService(RoleRepository roleRepository, PermissionRepository permissionRepository,
                       UserRepository userRepository, CurrentUser currentUser) {
        this.roleRepository = roleRepository;
        this.permissionRepository = permissionRepository;
        this.userRepository = userRepository;
        this.currentUser = currentUser;
    }

    @Transactional(readOnly = true)
    public List<RoleResponse> findAll() {
        return roleRepository.findAllWithPermissions().stream().map(this::toResponse).toList();
    }

    @Transactional(readOnly = true)
    public Role getWithPermissions(Long id) {
        return roleRepository.findWithPermissions(id).orElseThrow(() -> new NotFoundException("Role not found"));
    }

    @Transactional(readOnly = true)
    public List<PermissionResponse> allPermissions() {
        return permissionRepository.findAllByIsActiveTrueOrderByMenuGroupAscNameAsc().stream()
                .map(p -> new PermissionResponse(p.getId(), p.getCode(), p.getName(), p.getMenuGroup(), p.getDescription()))
                .toList();
    }

    @Transactional(readOnly = true)
    public Set<Long> permissionIdsOf(Long roleId) {
        return getWithPermissions(roleId).getPermissions().stream().map(Permission::getId).collect(java.util.stream.Collectors.toSet());
    }

    @Transactional
    public void updatePermissions(Long roleId, RolePermissionsRequest request) {
        Role role = getWithPermissions(roleId);
        if ("SUPER_ADMIN".equals(role.getCode()) && !currentUser.isSuperAdmin()) {
            throw new BusinessException("FORBIDDEN", "Only a Super Admin can change Super Admin permissions.");
        }
        Set<Long> requested = request.permissionIds() == null ? Set.of() : new HashSet<>(request.permissionIds());
        List<Permission> permissions = permissionRepository.findAllById(requested);
        // Guard: a non super-admin cannot grant the unlock permission
        if (!currentUser.isSuperAdmin()) {
            boolean grantsUnlock = permissions.stream().anyMatch(p -> "bills.unlock".equals(p.getCode()));
            if (grantsUnlock) {
                throw new BusinessException("FORBIDDEN", "Only a Super Admin can grant the unlock permission.");
            }
        }
        role.clearPermissions();
        permissions.forEach(role::addPermission);
        roleRepository.save(role);
    }

    public RoleResponse toRoleResponse(Role role) {
        return toResponse(role);
    }

    private RoleResponse toResponse(Role role) {
        return new RoleResponse(role.getId(), role.getName(), role.getCode(), role.getDescription(),
                Boolean.TRUE.equals(role.getIsActive()), userRepository.countByRoleId(role.getId()),
                role.getPermissions().size());
    }
}
