package com.erp.dto.request;

import jakarta.validation.constraints.NotBlank;
import jakarta.validation.constraints.NotNull;
import lombok.Data;
import java.time.LocalDate;

@Data
public class ExamRequest {
    @NotBlank(message = "Exam name is required")
    private String name;
    
    @NotNull(message = "Exam group ID is required")
    private Long examGroupId;
    
    @NotNull(message = "Start date is required")
    private LocalDate dateFrom;
    
    @NotNull(message = "End date is required")
    private LocalDate dateTo;
    
    private String note;
    private String exType;
    private Long sessionId;
}
