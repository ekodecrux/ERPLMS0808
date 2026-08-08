package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.SmsConfig;
import com.erp.service.SmsConfigService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/sms-config", "/api/v1/sms-config"})
@RequiredArgsConstructor
@Slf4j
public class SmsConfigController {

    private final SmsConfigService smsConfigService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<SmsConfig>>> getAll() {
        List<SmsConfig> list = smsConfigService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<SmsConfig>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<SmsConfig> result = smsConfigService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<SmsConfig>> getById(@PathVariable Long id) {
        return smsConfigService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<SmsConfig>> create(@RequestBody SmsConfig entity) {
        SmsConfig created = smsConfigService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("SmsConfig created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<SmsConfig>> update(@PathVariable Long id, @RequestBody SmsConfig entity) {
        SmsConfig updated = smsConfigService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("SmsConfig updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        smsConfigService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("SmsConfig deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(smsConfigService.count()));
    }
}
