package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.OnlineAdmission;
import com.erp.service.OnlineAdmissionService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;
import java.util.List;
import java.util.Map;

@RestController
@RequestMapping({"/api/v1/admin/online-students", "/api/v1/online-students"})
@RequiredArgsConstructor
@Slf4j
public class OnlineStudentController {

    private final OnlineAdmissionService onlineAdmissionService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<OnlineAdmission>>> getAll() {
        return ResponseEntity.ok(ApiResponse.success(onlineAdmissionService.getAll()));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<OnlineAdmission>> getById(@PathVariable Long id) {
        return ResponseEntity.ok(ApiResponse.success(onlineAdmissionService.getById(id).orElseThrow()));
    }

    @PostMapping
    public ResponseEntity<ApiResponse<OnlineAdmission>> create(@RequestBody Map<String, Object> request) {
        OnlineAdmission entity = new OnlineAdmission();
        entity.setFirstname((String) request.getOrDefault("firstname", ""));
        entity.setLastname((String) request.getOrDefault("lastname", ""));
        entity.setEmail((String) request.getOrDefault("email", ""));
        entity.setMobile((String) request.getOrDefault("mobile", ""));
        entity.setGender((String) request.getOrDefault("gender", ""));
        return ResponseEntity.ok(ApiResponse.success(onlineAdmissionService.create(entity)));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<OnlineAdmission>> update(@PathVariable Long id, @RequestBody Map<String, Object> request) {
        OnlineAdmission entity = new OnlineAdmission();
        entity.setFirstname((String) request.getOrDefault("firstname", ""));
        entity.setLastname((String) request.getOrDefault("lastname", ""));
        entity.setEmail((String) request.getOrDefault("email", ""));
        entity.setMobile((String) request.getOrDefault("mobile", ""));
        entity.setGender((String) request.getOrDefault("gender", ""));
        OnlineAdmission updated = onlineAdmissionService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success(updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<String>> delete(@PathVariable Long id) {
        onlineAdmissionService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Map<String, Object>>> count() {
        return ResponseEntity.ok(ApiResponse.success(Map.of("count", onlineAdmissionService.count())));
    }
}
