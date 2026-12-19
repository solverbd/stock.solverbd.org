package com.solverbd.billchallan.settings;

import org.springframework.data.jpa.repository.JpaRepository;

import java.util.Optional;

public interface AppSettingRepository extends JpaRepository<AppSetting, Long> {
    Optional<AppSetting> findFirstByOrderByIdAsc();
}
