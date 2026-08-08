package com.erp.dto.request;

import jakarta.validation.constraints.Email;
import jakarta.validation.constraints.NotBlank;
import jakarta.validation.constraints.Size;
import lombok.Data;

@Data
public class RegisterRequest {
    @NotBlank(message = "Username is required")
    private String username;
    
    @NotBlank(message = "Password is required")
    @Size(min = 6, message = "Password must be at least 6 characters")
    private String password;
    
    @NotBlank(message = "First name is required")
    private String firstname;
    
    private String middlename;
    private String lastname;
    
    @Email(message = "Invalid email format")
    private String email;
    
    private String mobileno;
    private String gender;
    private String dob;
    private String address;
    private String city;
    private String state;
    private String pincode;
    private String role;
    private Long schoolId;
}
