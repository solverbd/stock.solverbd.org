package com.solverbd.billchallan.web;

import com.solverbd.billchallan.common.dto.PageResponse;
import com.solverbd.billchallan.identity.UserService;
import com.solverbd.billchallan.identity.dto.UserDtos.PasswordChangeRequest;
import com.solverbd.billchallan.identity.dto.UserDtos.UserRequest;
import com.solverbd.billchallan.identity.dto.UserDtos.UserResponse;
import com.solverbd.billchallan.security.CurrentUser;
import jakarta.validation.Valid;
import org.springframework.http.HttpStatus;
import org.springframework.http.ResponseEntity;
import org.springframework.security.access.prepost.PreAuthorize;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.PathVariable;
import org.springframework.web.bind.annotation.PostMapping;
import org.springframework.web.bind.annotation.PutMapping;
import org.springframework.web.bind.annotation.RequestBody;
import org.springframework.web.bind.annotation.RequestMapping;
import org.springframework.web.bind.annotation.RequestParam;
import org.springframework.web.bind.annotation.RestController;

import java.util.Map;

@RestController
@RequestMapping("/api/users")
public class UserApiController {

    private final UserService userService;
    private final CurrentUser currentUser;

    public UserApiController(UserService userService, CurrentUser currentUser) {
        this.userService = userService;
        this.currentUser = currentUser;
    }

    @GetMapping
    @PreAuthorize("hasAuthority('users.manage')")
    public PageResponse<UserResponse> list(@RequestParam(required = false) String search,
                                           @RequestParam(required = false) Long roleId,
                                           @RequestParam(required = false) Boolean active,
                                           @RequestParam(defaultValue = "0") int page,
                                           @RequestParam(defaultValue = "10") int size) {
        return PageResponse.of(userService.search(search, roleId, active, PageUtils.pageable(page, size)),
                userService::toResponse);
    }

    @GetMapping("/{id}")
    @PreAuthorize("hasAuthority('users.manage')")
    public UserResponse get(@PathVariable Long id) {
        return userService.toResponse(userService.get(id));
    }

    @PostMapping
    @PreAuthorize("hasAuthority('users.manage')")
    public ResponseEntity<UserResponse> create(@Valid @RequestBody UserRequest request) {
        return ResponseEntity.status(HttpStatus.CREATED).body(userService.toResponse(userService.create(request)));
    }

    @PutMapping("/{id}")
    @PreAuthorize("hasAuthority('users.manage')")
    public UserResponse update(@PathVariable Long id, @Valid @RequestBody UserRequest request) {
        return userService.toResponse(userService.update(id, request));
    }

    @PostMapping("/{id}/toggle")
    @PreAuthorize("hasAuthority('users.manage')")
    public Map<String, Object> toggle(@PathVariable Long id) {
        userService.toggleActive(id);
        return Map.of("success", true);
    }

    @PostMapping("/{id}/reset-password")
    @PreAuthorize("hasAuthority('users.manage')")
    public Map<String, Object> resetPassword(@PathVariable Long id) {
        return Map.of("success", true, "password", userService.resetPassword(id));
    }

    @PostMapping("/change-password")
    public Map<String, Object> changeOwnPassword(@Valid @RequestBody PasswordChangeRequest request) {
        userService.changeOwnPassword(currentUser.username(), request);
        return Map.of("success", true);
    }
}
