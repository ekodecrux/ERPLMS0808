package com.erp.dto.request;

import jakarta.validation.constraints.NotNull;
import lombok.Data;
import java.time.LocalDate;

@Data
public class AttendanceRequest {
    @NotNull(message = "Class ID is required")
    private Long classId;
    
    @NotNull(message = "Section ID is required")
    private Long sectionId;
    
    @NotNull(message = "Attendance date is required")
    private LocalDate attendanceDate;
    
    private Long sessionId;
    private String attendanceType;
    private String remark;
}
