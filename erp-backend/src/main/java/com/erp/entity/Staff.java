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
@Table(name = "staff")
@NamedEntityGraph(name = "Staff.all", attributeNodes = {})
public class Staff extends BaseEntity {


    @Column(name = "staff_id")
    private String staffId;

    @Column(name = "joining_date")
    private LocalDate joiningDate;

    @Column(name = "title")
    private String title;

    @Column(name = "designation_id")
    private Long designationId;

    @Column(name = "department_id")
    private Long departmentId;

    @Column(name = "qualification")
    private String qualification;

    @Column(name = "specialization")
    private String specialization;

    @Column(name = "work_experience")
    private String workExperience;

    @Column(name = "note")
    private String note;

    @Column(name = "contact_no")
    private String contactNo;

    @Column(name = "emergency_contact_no")
    private String emergencyContactNo;

    @Column(name = "gender")
    private String gender;

    @Column(name = "date_of_birth")
    private LocalDate dateOfBirth;

    @Column(name = "date_of_joining")
    private LocalDate dateOfJoining;

    @Column(name = "date_of_leaving")
    private LocalDate dateOfLeaving;

    @Column(name = "address")
    private String address;

    @Column(name = "epf_no")
    private String epfNo;

    @Column(name = "basic_salary")
    private BigDecimal basicSalary;

    @Column(name = "contract_type")
    private String contractType;

    @Column(name = "shift")
    private String shift;

    @Column(name = "location")
    private String location;

    @Column(name = "facebook")
    private String facebook;

    @Column(name = "twitter")
    private String twitter;

    @Column(name = "linkedin")
    private String linkedin;

    @Column(name = "instagram")
    private String instagram;

    @Column(name = "image")
    private String image;

    @Column(name = "is_active")
    private String isActive;

    // Standard getters/setters via Lombok @Data
    // school_id, is_active, created_at, updated_at inherited from BaseEntity

    public static final String TABLE_NAME = "staff";
}
