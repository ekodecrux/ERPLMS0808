package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.CmsMenuItem;
import com.erp.service.CmsMenuItemService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/cms-menu-items", "/api/v1/cms-menu-items"})
@RequiredArgsConstructor
@Slf4j
public class CmsMenuItemController {

    private final CmsMenuItemService cmsMenuItemService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<CmsMenuItem>>> getAll() {
        List<CmsMenuItem> list = cmsMenuItemService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<CmsMenuItem>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<CmsMenuItem> result = cmsMenuItemService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<CmsMenuItem>> getById(@PathVariable Long id) {
        return cmsMenuItemService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<CmsMenuItem>> create(@RequestBody CmsMenuItem entity) {
        CmsMenuItem created = cmsMenuItemService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("CmsMenuItem created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<CmsMenuItem>> update(@PathVariable Long id, @RequestBody CmsMenuItem entity) {
        CmsMenuItem updated = cmsMenuItemService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("CmsMenuItem updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        cmsMenuItemService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("CmsMenuItem deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(cmsMenuItemService.count()));
    }
}
