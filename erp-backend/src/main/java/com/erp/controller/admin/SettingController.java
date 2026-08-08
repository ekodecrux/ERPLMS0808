package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Setting;
import com.erp.service.SettingService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/settings", "/api/v1/settings"})
@RequiredArgsConstructor
@Slf4j
public class SettingController {

    private final SettingService settingService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Setting>>> getAll() {
        List<Setting> list = settingService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<Setting>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<Setting> result = settingService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Setting>> getById(@PathVariable Long id) {
        return settingService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Setting>> create(@RequestBody Setting entity) {
        Setting created = settingService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("Setting created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Setting>> update(@PathVariable Long id, @RequestBody Setting entity) {
        Setting updated = settingService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("Setting updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        settingService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Setting deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(settingService.count()));
    }
}
