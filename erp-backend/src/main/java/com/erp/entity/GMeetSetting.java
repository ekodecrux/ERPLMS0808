package com.erp.entity;

import jakarta.persistence.*;
import lombok.AllArgsConstructor;
import lombok.Data;
import lombok.NoArgsConstructor;
import lombok.EqualsAndHashCode;
import java.math.BigDecimal;
import java.time.LocalDate;

@Data
@NoArgsConstructor
@AllArgsConstructor
@EqualsAndHashCode(callSuper = true)
@Entity
@Table(name = "gmeet_settings")
@NamedEntityGraph(name = "GMeetSetting.all", attributeNodes = {})
public class GMeetSetting extends BaseEntity {


    @Column(name = "name")
    private String name;

    @Column(name = "description")
    private String description;

    @Column(name = "is_active")
    private String isActive;

    // Standard getters/setters via Lombok @Data
    // school_id, is_active, created_at, updated_at inherited from BaseEntity

    public static final String TABLE_NAME = "gmeet_settings";
}
