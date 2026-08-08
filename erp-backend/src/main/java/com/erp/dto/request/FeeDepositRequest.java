package com.erp.dto.request;

import jakarta.validation.constraints.NotBlank;
import jakarta.validation.constraints.NotNull;
import jakarta.validation.constraints.Positive;
import lombok.Data;
import java.math.BigDecimal;
import java.time.LocalDate;

@Data
public class FeeDepositRequest {
    @NotNull(message = "Student ID is required")
    private Long studentId;
    
    @NotNull(message = "Fee group ID is required")
    private Long feeGroupId;
    
    @NotNull(message = "Fee type ID is required")
    private Long feeTypeId;
    
    @NotNull(message = "Amount is required")
    @Positive(message = "Amount must be positive")
    private BigDecimal amount;
    
    private LocalDate fine;
    private LocalDate discount;
    private LocalDate date;
    private String paymentMode;
    private String chequeNo;
    private String chequeDate;
    private String paymentNote;
    private String status;
}
