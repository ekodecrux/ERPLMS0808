package com.erp.entity;

import jakarta.persistence.*;
import com.fasterxml.jackson.annotation.JsonProperty;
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
@Table(name = "classes")
@NamedEntityGraph(name = "Class.all", attributeNodes = {})
public class Class extends BaseEntity {


    @Column(name = "class")
    @JsonProperty("class")
    private String className;

    @Column(name = "numeric_value")
    @JsonProperty("numericValue")
    private Integer numericValue;

    @Column(name = "is_active")
    private String isActive;

    // Standard getters/setters via Lombok @Data
    // school_id, is_active, created_at, updated_at inherited from BaseEntity

    public static final String TABLE_NAME = "classes";
}
