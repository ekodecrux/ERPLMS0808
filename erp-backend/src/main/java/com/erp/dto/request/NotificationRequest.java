package com.erp.dto.request;

import jakarta.validation.constraints.NotBlank;
import lombok.Data;

@Data
public class NotificationRequest {
    @NotBlank(message = "Title is required")
    private String title;
    
    @NotBlank(message = "Message is required")
    private String message;
    
    private String visibleFor;
    private String fileType;
    private String fileName;
    private Boolean sendPush;
    private Boolean sendEmail;
    private Boolean sendSms;
    private Boolean sendWhatsapp;
}
