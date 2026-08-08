package com.erp.dto.request;

import jakarta.validation.constraints.NotNull;
import jakarta.validation.constraints.Positive;
import lombok.Data;
import java.math.BigDecimal;
import java.time.LocalDate;

@Data
public class PayrollRequest {
    @NotNull(message = "Staff ID is required")
    private Long staffId;
    
    @NotNull(message = "Basic salary is required")
    @Positive
    private BigDecimal basicSalary;
    
    private BigDecimal hra;
    private BigDecimal ta;
    private BigDecimal da;
    private BigDecimal medical;
    private BigDecimal pf;
    private BigDecimal esi;
    private BigDecimal pt;
    private BigDecimal tds;
    private BigDecimal otherDeductions;
    private BigDecimal otherAllowances;
    
    @NotNull(message = "Month is required")
    private String month;
    
    @NotNull(message = "Year is required")
    private Integer year;
    
    private String paymentMode;
    private LocalDate paymentDate;
}
