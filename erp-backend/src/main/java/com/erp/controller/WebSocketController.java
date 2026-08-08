package com.erp.controller;

import com.erp.dto.response.ApiResponse;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.messaging.handler.annotation.MessageMapping;
import org.springframework.messaging.handler.annotation.Payload;
import org.springframework.messaging.handler.annotation.SendTo;
import org.springframework.messaging.simp.SimpMessagingTemplate;
import org.springframework.web.bind.annotation.RestController;

import java.util.Map;

/**
 * WebSocket Controller - real-time messaging
 * Migrated from: Chat.php, Notification.php, Chatuser_model.php
 */
@RestController
@RequiredArgsConstructor
@Slf4j
public class WebSocketController {

    private final SimpMessagingTemplate messagingTemplate;

    @MessageMapping("/chat/send")
    @SendTo("/topic/chat")
    public ApiResponse<Map<String, Object>> sendMessage(@Payload Map<String, Object> message) {
        log.info("Chat message received");
        return ApiResponse.success(message);
    }

    @MessageMapping("/chat/private")
    public void sendPrivateMessage(@Payload Map<String, Object> message) {
        String toUser = (String) message.get("toUser");
        messagingTemplate.convertAndSendToUser(toUser, "/queue/private", message);
    }

    @MessageMapping("/notification/send")
    @SendTo("/topic/notifications")
    public ApiResponse<Map<String, Object>> sendNotification(@Payload Map<String, Object> notification) {
        log.info("Notification broadcast");
        return ApiResponse.success(notification);
    }

    @MessageMapping("/attendance/update")
    @SendTo("/topic/attendance")
    public ApiResponse<Map<String, Object>> attendanceUpdate(@Payload Map<String, Object> data) {
        return ApiResponse.success(data);
    }

    @MessageMapping("/homework/new")
    @SendTo("/topic/homework")
    public ApiResponse<Map<String, Object>> newHomework(@Payload Map<String, Object> homework) {
        return ApiResponse.success(homework);
    }

    @MessageMapping("/typing")
    @SendTo("/topic/typing")
    public ApiResponse<Map<String, Object>> typingIndicator(@Payload Map<String, Object> data) {
        return ApiResponse.success(data);
    }

    public void sendPushNotification(String userId, Map<String, Object> notification) {
        messagingTemplate.convertAndSendToUser(userId, "/queue/push", notification);
    }
}
