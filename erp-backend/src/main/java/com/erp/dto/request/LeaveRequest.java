package com.erp.dto.request;

import jakarta.validation.constraints.NotBlank;
import jakarta.validation.constraints.NotNull;
import lombok.Data;
import java.time.LocalDate;

@Data
public class LeaveRequest {
    @NotNull(message = "Leave type is required")
    private Long leaveTypeId;
    
    @NotNull(message = "From date is required")
    private LocalDate fromDate;
    
    @NotNull(message = "To date is required")
    private LocalDate toDate;
    
    @NotBlank(message = "Reason is required")
    private String reason;
    
    private String applyBy;
    private Long userId;
    private String status;
}
