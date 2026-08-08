package com.erp.dto.request;

import jakarta.validation.constraints.NotBlank;
import lombok.Data;
import java.time.LocalDate;

@Data
public class StudentRequest {
    private String admissionNo;
    private String rollNo;
    private LocalDate admissionDate;
    
    @NotBlank(message = "First name is required")
    private String firstname;
    private String middlename;
    private String lastname;
    private String image;
    private String mobileno;
    private String email;
    private String state;
    private String city;
    private String pincode;
    private String religion;
    private String cast;
    private LocalDate dob;
    private String currentAddress;
    private String permanentAddress;
    private Long categoryId;
    private String adharNo;
    private String samagraId;
    private String bankAccountNo;
    private String bankName;
    private String ifscCode;
    private String guardianName;
    private String guardianRelation;
    private String guardianPhone;
    private String guardianAddress;
    private String fatherName;
    private String fatherPhone;
    private String fatherOccupation;
    private String motherName;
    private String motherPhone;
    private String motherOccupation;
    private String gender;
    private String rte;
    private String bloodGroup;
    private Long schoolHouseId;
    private Long hostelRoomId;
    private Long vehrouteId;
    private Long classId;
    private Long sectionId;
    private Long sessionId;
    private String isActive;
}
