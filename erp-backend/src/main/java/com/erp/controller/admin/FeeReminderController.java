package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.FeeReminder;
import com.erp.service.FeeReminderService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;
import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/fee-reminders", "/api/v1/fee-reminders"})
@RequiredArgsConstructor
@Slf4j
public class FeeReminderController {

    private final FeeReminderService feeReminderService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<FeeReminder>>> getAll() {
        return ResponseEntity.ok(ApiResponse.success(feeReminderService.getAll()));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<FeeReminder>> getById(@PathVariable Long id) {
        return ResponseEntity.ok(ApiResponse.success(feeReminderService.getById(id).orElseThrow()));
    }

    @PostMapping
    public ResponseEntity<ApiResponse<FeeReminder>> create(@RequestBody FeeReminder entity) {
        return ResponseEntity.ok(ApiResponse.success(feeReminderService.create(entity)));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<FeeReminder>> update(@PathVariable Long id, @RequestBody FeeReminder entity) {
        return ResponseEntity.ok(ApiResponse.success(feeReminderService.update(id, entity)));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<String>> delete(@PathVariable Long id) {
        feeReminderService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Deleted successfully", null));
    }

    @PostMapping("/send-reminders")
    public ResponseEntity<ApiResponse<String>> sendReminders() {
        feeReminderService.sendReminders();
        return ResponseEntity.ok(ApiResponse.success("Reminders sent", null));
    }
}
