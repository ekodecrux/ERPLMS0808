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
@Table(name = "student_attendences")
@NamedEntityGraph(name = "StudentAttendance.all", attributeNodes = {})
public class StudentAttendance extends BaseEntity {


    @Column(name = "student_id")
    private Long studentId;

    @Column(name = "attendence_type_id")
    private Long attendanceTypeId;

    @Column(name = "attendence_date")
    private LocalDate attendanceDate;

    @Column(name = "remark")
    private String remark;

    @Column(name = "class_id")
    private Long classId;

    @Column(name = "section_id")
    private Long sectionId;

    @Column(name = "subject_id")
    private Long subjectId;

    @Column(name = "session_id")
    private Long sessionId;

    @Column(name = "is_active")
    private String isActive;

    // Standard getters/setters via Lombok @Data
    // school_id, is_active, created_at, updated_at inherited from BaseEntity

    public static final String TABLE_NAME = "student_attendences";
}
