package com.erp.controller.onlineadmission;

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
@RequestMapping({"/api/v1/admin/online-admission", "/api/v1/admin/onlineadmission", "/api/v1/online-admission", "/api/v1/onlineadmission"})
@RequiredArgsConstructor
@Slf4j
public class OnlineAdmissionController {

    private final OnlineAdmissionService onlineAdmissionService;

    @GetMapping
    public ResponseEntity<ApiResponse<Object>> getAll() {
        return ResponseEntity.ok(ApiResponse.success((Object) onlineAdmissionService.getAll()));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Object>> getById(@PathVariable Long id) {
        return ResponseEntity.ok(ApiResponse.success((Object) onlineAdmissionService.getById(id).orElse(null)));
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Object>> create(@RequestBody Map<String, Object> request) {
        OnlineAdmission entity = new OnlineAdmission();
        entity.setFirstname((String) request.getOrDefault("firstname", ""));
        entity.setLastname((String) request.getOrDefault("lastname", ""));
        entity.setEmail((String) request.getOrDefault("email", ""));
        entity.setMobile((String) request.getOrDefault("mobile", ""));
        entity.setGender((String) request.getOrDefault("gender", ""));
        return ResponseEntity.ok(ApiResponse.success((Object) onlineAdmissionService.create(entity)));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Object>> count() {
        return ResponseEntity.ok(ApiResponse.success((Object) Map.of("count", onlineAdmissionService.count())));
    }
}
