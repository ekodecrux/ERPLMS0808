package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.FrontCmsSetting;
import com.erp.service.FrontCmsSettingService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;
import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/cms-settings", "/api/v1/cms-settings"})
@RequiredArgsConstructor
@Slf4j
public class FrontCmsSettingController {

    private final FrontCmsSettingService frontCmsSettingService;

    @GetMapping
    public ResponseEntity<ApiResponse<Object>> getAll() {
        return ResponseEntity.ok(ApiResponse.success((Object) frontCmsSettingService.getAll()));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Object>> getById(@PathVariable Long id) {
        return ResponseEntity.ok(ApiResponse.success((Object) frontCmsSettingService.getById(id).orElse(null)));
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Object>> create(@RequestBody FrontCmsSetting entity) {
        return ResponseEntity.ok(ApiResponse.success((Object) frontCmsSettingService.create(entity)));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Object>> update(@PathVariable Long id, @RequestBody FrontCmsSetting entity) {
        return ResponseEntity.ok(ApiResponse.success((Object) frontCmsSettingService.update(id, entity)));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<String>> delete(@PathVariable Long id) {
        frontCmsSettingService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Deleted successfully", null));
    }
}
