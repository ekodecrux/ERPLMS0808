package com.erp.dto.request;

import jakarta.validation.constraints.NotBlank;
import jakarta.validation.constraints.NotNull;
import lombok.Data;

@Data
public class ChatRequest {
    @NotNull(message = "To user ID is required")
    private Long toUserId;
    
    @NotBlank(message = "Message is required")
    private String message;
    
    private String fileType;
    private String fileName;
}
