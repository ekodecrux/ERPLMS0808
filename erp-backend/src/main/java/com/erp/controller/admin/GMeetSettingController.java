package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.GMeetSetting;
import com.erp.service.GMeetSettingService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/gmeet-settings", "/api/v1/gmeet-settings"})
@RequiredArgsConstructor
@Slf4j
public class GMeetSettingController {

    private final GMeetSettingService gMeetSettingService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<GMeetSetting>>> getAll() {
        List<GMeetSetting> list = gMeetSettingService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<GMeetSetting>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<GMeetSetting> result = gMeetSettingService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<GMeetSetting>> getById(@PathVariable Long id) {
        return gMeetSettingService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<GMeetSetting>> create(@RequestBody GMeetSetting entity) {
        GMeetSetting created = gMeetSettingService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("GMeetSetting created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<GMeetSetting>> update(@PathVariable Long id, @RequestBody GMeetSetting entity) {
        GMeetSetting updated = gMeetSettingService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("GMeetSetting updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        gMeetSettingService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("GMeetSetting deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(gMeetSettingService.count()));
    }
}
