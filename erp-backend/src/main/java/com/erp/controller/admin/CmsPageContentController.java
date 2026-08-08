package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.CmsPageContent;
import com.erp.service.CmsPageContentService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/cms-page-content", "/api/v1/cms-page-content"})
@RequiredArgsConstructor
@Slf4j
public class CmsPageContentController {

    private final CmsPageContentService cmsPageContentService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<CmsPageContent>>> getAll() {
        List<CmsPageContent> list = cmsPageContentService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<CmsPageContent>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<CmsPageContent> result = cmsPageContentService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<CmsPageContent>> getById(@PathVariable Long id) {
        return cmsPageContentService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<CmsPageContent>> create(@RequestBody CmsPageContent entity) {
        CmsPageContent created = cmsPageContentService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("CmsPageContent created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<CmsPageContent>> update(@PathVariable Long id, @RequestBody CmsPageContent entity) {
        CmsPageContent updated = cmsPageContentService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("CmsPageContent updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        cmsPageContentService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("CmsPageContent deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(cmsPageContentService.count()));
    }
}
