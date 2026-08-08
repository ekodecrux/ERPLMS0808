package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.CmsMedia;
import com.erp.service.CmsMediaService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/cms-media", "/api/v1/cms-media"})
@RequiredArgsConstructor
@Slf4j
public class CmsMediaController {

    private final CmsMediaService cmsMediaService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<CmsMedia>>> getAll() {
        List<CmsMedia> list = cmsMediaService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<CmsMedia>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<CmsMedia> result = cmsMediaService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<CmsMedia>> getById(@PathVariable Long id) {
        return cmsMediaService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<CmsMedia>> create(@RequestBody CmsMedia entity) {
        CmsMedia created = cmsMediaService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("CmsMedia created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<CmsMedia>> update(@PathVariable Long id, @RequestBody CmsMedia entity) {
        CmsMedia updated = cmsMediaService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("CmsMedia updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        cmsMediaService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("CmsMedia deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(cmsMediaService.count()));
    }
}
