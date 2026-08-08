package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.CmsMenu;
import com.erp.service.CmsMenuService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/cms-menus", "/api/v1/cms-menus"})
@RequiredArgsConstructor
@Slf4j
public class CmsMenuController {

    private final CmsMenuService cmsMenuService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<CmsMenu>>> getAll() {
        List<CmsMenu> list = cmsMenuService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<CmsMenu>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<CmsMenu> result = cmsMenuService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<CmsMenu>> getById(@PathVariable Long id) {
        return cmsMenuService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<CmsMenu>> create(@RequestBody CmsMenu entity) {
        CmsMenu created = cmsMenuService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("CmsMenu created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<CmsMenu>> update(@PathVariable Long id, @RequestBody CmsMenu entity) {
        CmsMenu updated = cmsMenuService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("CmsMenu updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        cmsMenuService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("CmsMenu deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(cmsMenuService.count()));
    }
}
