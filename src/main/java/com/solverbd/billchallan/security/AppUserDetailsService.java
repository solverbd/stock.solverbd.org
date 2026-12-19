package com.solverbd.billchallan.security;

import com.solverbd.billchallan.identity.User;
import com.solverbd.billchallan.identity.UserRepository;
import org.springframework.security.core.userdetails.UserDetails;
import org.springframework.security.core.userdetails.UserDetailsService;
import org.springframework.security.core.userdetails.UsernameNotFoundException;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;

import java.util.List;

@Service
public class AppUserDetailsService implements UserDetailsService {

    private final UserRepository userRepository;

    public AppUserDetailsService(UserRepository userRepository) {
        this.userRepository = userRepository;
    }

    @Override
    @Transactional(readOnly = true)
    public UserDetails loadUserByUsername(String username) throws UsernameNotFoundException {
        User user = userRepository.findWithRoleByUsernameOrEmail(username, username)
                .orElseThrow(() -> new UsernameNotFoundException("Invalid username or password"));
        List<String> permissionCodes = userRepository.findPermissionCodesByRoleId(user.getRole().getId());
        return new AppUserPrincipal(user, permissionCodes);
    }
}
