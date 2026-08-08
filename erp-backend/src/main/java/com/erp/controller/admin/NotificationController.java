package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Notification;
import com.erp.service.NotificationService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;
import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/notifications", "/api/v1/notifications"})
@RequiredArgsConstructor
@Slf4j
public class NotificationController {

    private final NotificationService notificationService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Notification>>> getAll() {
        return ResponseEntity.ok(ApiResponse.success(notificationService.getAll()));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Notification>> getById(@PathVariable Long id) {
        return ResponseEntity.ok(ApiResponse.success(notificationService.getById(id).orElseThrow()));
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Notification>> create(@RequestBody Notification entity) {
        return ResponseEntity.ok(ApiResponse.success(notificationService.create(entity)));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<String>> delete(@PathVariable Long id) {
        notificationService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Deleted successfully", null));
    }

    @PostMapping("/birthday-notifications")
    public ResponseEntity<ApiResponse<String>> sendBirthdayNotifications() {
        notificationService.sendBirthdayNotifications();
        return ResponseEntity.ok(ApiResponse.success("Birthday notifications sent", null));
    }
}
