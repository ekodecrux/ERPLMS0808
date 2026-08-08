package com.erp.entity;
import com.fasterxml.jackson.annotation.JsonProperty;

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
@Table(name = "feetypes")
@NamedEntityGraph(name = "FeeType.all", attributeNodes = {})
public class FeeType extends BaseEntity {


    @Column(name = "name")
    @JsonProperty("feeType")
    private String name;

    @Column(name = "description")
    private String description;

    @Column(name = "is_active")
    private String isActive;

    // Standard getters/setters via Lombok @Data
    // school_id, is_active, created_at, updated_at inherited from BaseEntity

    public static final String TABLE_NAME = "feetypes";
}
