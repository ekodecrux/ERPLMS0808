package com.erp.entity;

import jakarta.persistence.*;
import lombok.AllArgsConstructor;
import lombok.Data;
import lombok.NoArgsConstructor;
import lombok.EqualsAndHashCode;
import com.fasterxml.jackson.annotation.JsonProperty;
import java.math.BigDecimal;
import java.time.LocalDate;

@Data
@NoArgsConstructor
@AllArgsConstructor
@EqualsAndHashCode(callSuper = true)
@Entity
@Table(name = "staff")
public class Staff extends BaseEntity {

    @JsonProperty("employeeId")
    @Column(name = "staff_id")
    private String staffId;

    @JsonProperty("firstname")
    @Column(name = "name")
    private String name;

    @JsonProperty("lastname")
    @Column(name = "surname")
    private String surname;

    @JsonProperty("email")
    @Column(name = "email")
    private String email;

    @JsonProperty("mobileno")
    @Column(name = "contact_no")
    private String contactNo;

    @JsonProperty("emergency_contact_no")
    @Column(name = "emergency_contact_no")
    private String emergencyContactNo;

    @JsonProperty("gender")
    @Column(name = "gender")
    private String gender;

    @JsonProperty("dob")
    @Column(name = "dob")
    private LocalDate dob;

    @JsonProperty("joiningDate")
    @Column(name = "date_of_joining")
    private LocalDate dateOfJoining;

    @JsonProperty("qualification")
    @Column(name = "qualification")
    private String qualification;

    @JsonProperty("workExperience")
    @Column(name = "work_exp")
    private String workExp;

    @JsonProperty("note")
    @Column(name = "note")
    private String note;

    @JsonProperty("image")
    @Column(name = "image")
    private String image;

    @JsonProperty("designationId")
    @Column(name = "designation_id")
    private Long designationId;

    @JsonProperty("departmentId")
    @Column(name = "department_id")
    private Long departmentId;

    @Column(name = "is_active")
    private String isActive;

    public static final String TABLE_NAME = "staff";
}
