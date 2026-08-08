package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.SchSetting;
import com.erp.service.SchSettingService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;
import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/school-settings", "/api/v1/school-settings"})
@RequiredArgsConstructor
@Slf4j
public class SchSettingController {

    private final SchSettingService schSettingService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<SchSetting>>> getAll() {
        return ResponseEntity.ok(ApiResponse.success(schSettingService.getAll()));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Object>> getById(@PathVariable Long id) {
        return ResponseEntity.ok(ApiResponse.success((Object) schSettingService.getById(id).orElse(null)));
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Object>> create(@RequestBody SchSetting entity) {
        return ResponseEntity.ok(ApiResponse.success((Object) schSettingService.create(entity)));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Object>> update(@PathVariable Long id, @RequestBody SchSetting entity) {
        return ResponseEntity.ok(ApiResponse.success((Object) schSettingService.update(id, entity)));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<String>> delete(@PathVariable Long id) {
        schSettingService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Deleted successfully", null));
    }
}
