package com.erp.dto.request;

import jakarta.validation.constraints.NotBlank;
import jakarta.validation.constraints.NotNull;
import lombok.Data;
import java.time.LocalDate;

@Data
public class HomeworkRequest {
    @NotNull(message = "Class ID is required")
    private Long classId;
    
    @NotNull(message = "Section ID is required")
    private Long sectionId;
    
    @NotNull(message = "Subject ID is required")
    private Long subjectId;
    
    @NotNull(message = "Staff ID is required")
    private Long staffId;
    
    @NotNull(message = "Homework date is required")
    private LocalDate homeworkDate;
    
    @NotNull(message = "Upload date is required")
    private LocalDate uploadDate;
    
    @NotBlank(message = "Description is required")
    private String description;
    
    private String fileName;
}
