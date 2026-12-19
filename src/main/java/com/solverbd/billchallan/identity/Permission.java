package com.solverbd.billchallan.identity;

import com.solverbd.billchallan.common.entity.BaseEntity;
import jakarta.persistence.Column;
import jakarta.persistence.Entity;
import jakarta.persistence.Table;

@Entity
@Table(name = "permissions")
public class Permission extends BaseEntity {

    @Column(name = "code", nullable = false, length = 80)
    private String code;

    @Column(name = "name", nullable = false, length = 120)
    private String name;

    @Column(name = "menu_group", length = 60)
    private String menuGroup;

    @Column(name = "description", length = 255)
    private String description;

    public String getCode() { return code; }
    public void setCode(String code) { this.code = code; }

    public String getName() { return name; }
    public void setName(String name) { this.name = name; }

    public String getMenuGroup() { return menuGroup; }
    public void setMenuGroup(String menuGroup) { this.menuGroup = menuGroup; }

    public String getDescription() { return description; }
    public void setDescription(String description) { this.description = description; }
}
