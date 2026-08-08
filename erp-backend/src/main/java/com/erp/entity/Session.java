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
@Table(name = "sessions")
@NamedEntityGraph(name = "Session.all", attributeNodes = {})
public class Session extends BaseEntity {


    @Column(name = "session")
    private String sessionName;

    @Column(name = "session_start")
    private LocalDate sessionStart;

    @Column(name = "session_end")
    private LocalDate sessionEnd;

    @Column(name = "is_active")
    private String isActive;

    // Standard getters/setters via Lombok @Data
    // school_id, is_active, created_at, updated_at inherited from BaseEntity

    public static final String TABLE_NAME = "sessions";
}
