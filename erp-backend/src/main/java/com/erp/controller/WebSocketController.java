package com.erp.controller;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Chat;
import com.erp.service.ChatService;
import com.erp.tenant.TenantContext;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.messaging.handler.annotation.MessageMapping;
import org.springframework.messaging.handler.annotation.Payload;
import org.springframework.messaging.handler.annotation.SendTo;
import org.springframework.messaging.simp.SimpMessageHeaderAccessor;
import org.springframework.messaging.simp.SimpMessagingTemplate;
import org.springframework.web.bind.annotation.RestController;

import java.util.Map;
import java.util.List;

@RestController
@RequiredArgsConstructor
@Slf4j
public class WebSocketController {

    private final SimpMessagingTemplate messagingTemplate;
    private final ChatService chatService;

    @MessageMapping("/chat/send")
    @SendTo("/topic/chat")
    public ApiResponse<Chat> sendMessage(@Payload Map<String, Object> message, SimpMessageHeaderAccessor headerAccessor) {
        log.info("Chat message received: {}", message);
        
        // Try to get tenant from headers if not set
        String tenantId = (String) headerAccessor.getFirstNativeHeader("X-Tenant-ID");
        if (tenantId != null) {
            TenantContext.setTenantId(tenantId);
        } else {
            // Default to 1 if not provided
            TenantContext.setTenantId("1");
        }

        try {
            Chat chat = new Chat();
            chat.setMessage((String) message.get("message"));
            chat.setUserId(Long.valueOf(message.get("userId").toString()));
            chat.setIsActive("yes");
            
            Chat savedChat = chatService.create(chat);
            return ApiResponse.success(savedChat);
        } finally {
            TenantContext.clear();
        }
    }

    @MessageMapping("/chat/private")
    public void sendPrivateMessage(@Payload Map<String, Object> message, SimpMessageHeaderAccessor headerAccessor) {
        String toUser = (String) message.get("toUser");
        
        String tenantId = (String) headerAccessor.getFirstNativeHeader("X-Tenant-ID");
        if (tenantId != null) {
            TenantContext.setTenantId(tenantId);
        } else {
            TenantContext.setTenantId("1");
        }
        
        try {
            // Broadcast for now as simple implementation
            messagingTemplate.convertAndSendToUser(toUser, "/queue/private", message);
        } finally {
            TenantContext.clear();
        }
    }

    @MessageMapping("/notification/send")
    @SendTo("/topic/notifications")
    public ApiResponse<Map<String, Object>> sendNotification(@Payload Map<String, Object> notification) {
        log.info("Notification broadcast");
        return ApiResponse.success(notification);
    }

    @MessageMapping("/typing")
    @SendTo("/topic/typing")
    public ApiResponse<Map<String, Object>> typingIndicator(@Payload Map<String, Object> data) {
        return ApiResponse.success(data);
    }
}
