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
@Table(name = "students")
@NamedEntityGraph(name = "Student.all", attributeNodes = {})
public class Student extends BaseEntity {


    @Column(name = "admission_no")
    @JsonProperty("admissionNo")
    private String admissionNo;

    @Column(name = "roll_no")
    private String rollNo;

    @Column(name = "admission_date")
    private LocalDate admissionDate;

    @Column(name = "firstname")
    @JsonProperty("firstname")
    private String firstname;

    @Column(name = "middlename")
    private String middlename;

    @Column(name = "lastname")
    @JsonProperty("lastname")
    private String lastname;

    @Column(name = "image")
    private String image;

    @Column(name = "mobileno")
    @JsonProperty("mobileno")
    private String mobileno;

    @Column(name = "email")
    private String email;

    @Column(name = "state")
    private String state;

    @Column(name = "city")
    private String city;

    @Column(name = "pincode")
    private String pincode;

    @Column(name = "religion")
    private String religion;

    @Column(name = "category")
    private String category;

    @Column(name = "dob")
    private LocalDate dob;

    @Column(name = "current_address")
    private String currentAddress;

    @Column(name = "permanent_address")
    private String permanentAddress;

    @Column(name = "category_id")
    private Long categoryId;

    @Column(name = "adhar_no")
    private String adharNo;

    @Column(name = "samagra_id")
    private String samagraId;

    @Column(name = "aadhaarno")
    private String aadhaarNo;

    @Column(name = "penno")
    private String penNo;

    @Column(name = "aapaarid")
    private String aapaarId;

    @Column(name = "bank_account_no")
    private String bankAccountNo;

    @Column(name = "bank_name")
    private String bankName;

    @Column(name = "ifsc_code")
    private String ifscCode;

    @Column(name = "guardian_name")
    private String guardianName;

    @Column(name = "guardian_relation")
    private String guardianRelation;

    @Column(name = "guardian_phone")
    private String guardianPhone;

    @Column(name = "guardian_address")
    private String guardianAddress;

    @Column(name = "guardian_occupation")
    private String guardianOccupation;

    @Column(name = "guardian_is")
    private String guardianIs;

    @Column(name = "guardian_email")
    private String guardianEmail;

    @Column(name = "father_name")
    private String fatherName;

    @Column(name = "father_phone")
    private String fatherPhone;

    @Column(name = "father_occupation")
    private String fatherOccupation;

    @Column(name = "father_pic")
    private String fatherPic;

    @Column(name = "mother_name")
    private String motherName;

    @Column(name = "mother_phone")
    private String motherPhone;

    @Column(name = "mother_occupation")
    private String motherOccupation;

    @Column(name = "mother_pic")
    private String motherPic;

    @Column(name = "guardian_pic")
    private String guardianPic;

    @Column(name = "gender")
    private String gender;

    @Column(name = "rte")
    private String rte;

    @Column(name = "blood_group")
    private String bloodGroup;

    @Column(name = "school_house_id")
    private Long schoolHouseId;

    @Column(name = "hostel_room_id")
    private Long hostelRoomId;

    @Column(name = "vehroute_id")
    private Long vehrouteId;

    @Column(name = "previous_school")
    private String previousSchool;

    @Column(name = "note")
    private String note;

    @Column(name = "height")
    private String height;

    @Column(name = "weight")
    private String weight;

    @Column(name = "measurement_date")
    private LocalDate measurementDate;

    @Column(name = "dis_reason")
    private String disReason;

    @Column(name = "dis_note")
    private String disNote;

    @Column(name = "app_key")
    private String appKey;

    @Column(name = "parent_app_key")
    private String parentAppKey;

    @Column(name = "parent_id")
    private Long parentId;

    // Standard getters/setters via Lombok @Data
    // school_id, is_active, created_at, updated_at inherited from BaseEntity

    public static final String TABLE_NAME = "students";
}
