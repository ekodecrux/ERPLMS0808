package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.CmsPage;
import com.erp.service.CmsPageService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/cms-pages", "/api/v1/cms-pages"})
@RequiredArgsConstructor
@Slf4j
public class CmsPageController {

    private final CmsPageService cmsPageService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<CmsPage>>> getAll() {
        List<CmsPage> list = cmsPageService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<CmsPage>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<CmsPage> result = cmsPageService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<CmsPage>> getById(@PathVariable Long id) {
        return cmsPageService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<CmsPage>> create(@RequestBody CmsPage entity) {
        CmsPage created = cmsPageService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("CmsPage created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<CmsPage>> update(@PathVariable Long id, @RequestBody CmsPage entity) {
        CmsPage updated = cmsPageService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("CmsPage updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        cmsPageService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("CmsPage deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(cmsPageService.count()));
    }
}
