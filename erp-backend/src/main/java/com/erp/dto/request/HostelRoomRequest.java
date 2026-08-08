package com.erp.dto.request;

import jakarta.validation.constraints.NotBlank;
import jakarta.validation.constraints.NotNull;
import lombok.Data;

@Data
public class HostelRoomRequest {
    @NotNull(message = "Hostel ID is required")
    private Long hostelId;
    
    @NotNull(message = "Room type ID is required")
    private Long roomTypeId;
    
    @NotBlank(message = "Room number is required")
    private String roomNo;
    
    private Integer capacity;
    private Integer currentOccupancy;
    private String description;
    private String isActive;
}
