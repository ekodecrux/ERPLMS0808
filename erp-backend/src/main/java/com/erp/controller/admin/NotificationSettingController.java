package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.NotificationSetting;
import com.erp.service.NotificationSettingService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/notification-settings", "/api/v1/notification-settings"})
@RequiredArgsConstructor
@Slf4j
public class NotificationSettingController {

    private final NotificationSettingService notificationSettingService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<NotificationSetting>>> getAll() {
        List<NotificationSetting> list = notificationSettingService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<NotificationSetting>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<NotificationSetting> result = notificationSettingService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<NotificationSetting>> getById(@PathVariable Long id) {
        return notificationSettingService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<NotificationSetting>> create(@RequestBody NotificationSetting entity) {
        NotificationSetting created = notificationSettingService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("NotificationSetting created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<NotificationSetting>> update(@PathVariable Long id, @RequestBody NotificationSetting entity) {
        NotificationSetting updated = notificationSettingService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("NotificationSetting updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        notificationSettingService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("NotificationSetting deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(notificationSettingService.count()));
    }
}
