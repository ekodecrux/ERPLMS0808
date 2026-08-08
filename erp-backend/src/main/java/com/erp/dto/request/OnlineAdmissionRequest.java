package com.erp.dto.request;

import jakarta.validation.constraints.Email;
import jakarta.validation.constraints.NotBlank;
import jakarta.validation.constraints.NotNull;
import lombok.Data;
import java.time.LocalDate;

@Data
public class OnlineAdmissionRequest {
    @NotBlank(message = "Student name is required")
    private String studentName;
    
    @NotBlank(message = "Father name is required")
    private String fatherName;
    
    @NotBlank(message = "Mother name is required")
    private String motherName;
    
    private String dob;
    private String gender;
    private String mobileNo;
    
    @Email
    private String email;
    
    private String address;
    private String city;
    private String state;
    private String pincode;
    
    @NotNull(message = "Class is required")
    private Long classId;
    
    @NotNull(message = "Section is required")
    private Long sectionId;
    
    private String session;
    private String admissionDate;
    private String paymentStatus;
    private String transactionId;
}
