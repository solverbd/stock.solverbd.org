package com.solverbd.billchallan.config;

import com.solverbd.billchallan.identity.Role;
import com.solverbd.billchallan.identity.RoleRepository;
import com.solverbd.billchallan.identity.User;
import com.solverbd.billchallan.identity.UserRepository;
import com.solverbd.billchallan.settings.AppSetting;
import com.solverbd.billchallan.settings.SettingsService;
import org.slf4j.Logger;
import org.slf4j.LoggerFactory;
import org.springframework.beans.factory.annotation.Value;
import org.springframework.boot.CommandLineRunner;
import org.springframework.security.crypto.password.PasswordEncoder;
import org.springframework.stereotype.Component;
import org.springframework.transaction.annotation.Transactional;

/**
 * Creates the initial Super Admin account and default company settings on first start.
 */
@Component
public class DataInitializer implements CommandLineRunner {

    private static final Logger log = LoggerFactory.getLogger(DataInitializer.class);

    private final UserRepository userRepository;
    private final RoleRepository roleRepository;
    private final PasswordEncoder passwordEncoder;
    private final SettingsService settingsService;

    @Value("${app.admin.username:superadmin}")
    private String adminUsername;
    @Value("${app.admin.email:superadmin@solverbd.org}")
    private String adminEmail;
    @Value("${app.admin.password:Admin@12345}")
    private String adminPassword;
    @Value("${app.admin.full-name:Super Admin}")
    private String adminFullName;

    public DataInitializer(UserRepository userRepository, RoleRepository roleRepository,
                           PasswordEncoder passwordEncoder, SettingsService settingsService) {
        this.userRepository = userRepository;
        this.roleRepository = roleRepository;
        this.passwordEncoder = passwordEncoder;
        this.settingsService = settingsService;
    }

    @Override
    @Transactional
    public void run(String... args) {
        settingsService.getOrCreate();
        if (userRepository.count() > 0) {
            return;
        }
        Role superAdminRole = roleRepository.findByCode("SUPER_ADMIN")
                .orElseThrow(() -> new IllegalStateException("SUPER_ADMIN role missing. Check Flyway seed migration."));
        User admin = new User();
        admin.setFullName(adminFullName);
        admin.setUsername(adminUsername.toLowerCase());
        admin.setEmail(adminEmail.toLowerCase());
        admin.setUserCode("SA-0001");
        admin.setRole(superAdminRole);
        admin.setPasswordHash(passwordEncoder.encode(adminPassword));
        admin.setMustChangePassword(false);
        admin.setIsActive(true);
        userRepository.save(admin);
        log.info("Created initial Super Admin user '{}'", adminUsername);
    }
}
