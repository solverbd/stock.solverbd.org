package com.solverbd.billchallan.web;

import com.solverbd.billchallan.identity.RoleService;
import com.solverbd.billchallan.identity.dto.UserDtos.PermissionResponse;
import com.solverbd.billchallan.identity.dto.UserDtos.RolePermissionsRequest;
import com.solverbd.billchallan.identity.dto.UserDtos.RoleResponse;
import jakarta.validation.Valid;
import org.springframework.security.access.prepost.PreAuthorize;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.PathVariable;
import org.springframework.web.bind.annotation.PostMapping;
import org.springframework.web.bind.annotation.PutMapping;
import org.springframework.web.bind.annotation.RequestBody;
import org.springframework.web.bind.annotation.RequestMapping;
import org.springframework.web.bind.annotation.RestController;

import java.util.List;
import java.util.Map;

@RestController
@RequestMapping("/api/roles")
public class RoleApiController {

    private final RoleService roleService;

    public RoleApiController(RoleService roleService) {
        this.roleService = roleService;
    }

    @GetMapping
    public List<RoleResponse> list() {
        return roleService.findAll();
    }

    @GetMapping("/permissions")
    @PreAuthorize("hasAuthority('roles.manage')")
    public List<PermissionResponse> permissions() {
        return roleService.allPermissions();
    }

    @GetMapping("/{id}/permissions")
    @PreAuthorize("hasAuthority('roles.manage')")
    public Map<String, Object> rolePermissions(@PathVariable Long id) {
        return Map.of("role", roleService.toRoleResponse(roleService.getWithPermissions(id)),
                "permissionIds", roleService.permissionIdsOf(id));
    }

    @PutMapping("/{id}/permissions")
    @PreAuthorize("hasAuthority('roles.manage')")
    public Map<String, Object> updatePermissions(@PathVariable Long id, @Valid @RequestBody RolePermissionsRequest request) {
        roleService.updatePermissions(id, request);
        return Map.of("success", true);
    }
}
