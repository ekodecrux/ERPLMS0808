package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ZoomSetting;
import com.erp.service.ZoomSettingService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/zoom-settings", "/api/v1/zoom-settings"})
@RequiredArgsConstructor
@Slf4j
public class ZoomSettingController {

    private final ZoomSettingService zoomSettingService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<ZoomSetting>>> getAll() {
        List<ZoomSetting> list = zoomSettingService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<ZoomSetting>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<ZoomSetting> result = zoomSettingService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<ZoomSetting>> getById(@PathVariable Long id) {
        return zoomSettingService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<ZoomSetting>> create(@RequestBody ZoomSetting entity) {
        ZoomSetting created = zoomSettingService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("ZoomSetting created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<ZoomSetting>> update(@PathVariable Long id, @RequestBody ZoomSetting entity) {
        ZoomSetting updated = zoomSettingService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("ZoomSetting updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        zoomSettingService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("ZoomSetting deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(zoomSettingService.count()));
    }
}
