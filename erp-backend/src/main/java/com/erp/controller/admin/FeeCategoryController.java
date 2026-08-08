package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.FeeCategory;
import com.erp.service.FeeCategoryService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/fee-categories", "/api/v1/fee-categories"})
@RequiredArgsConstructor
@Slf4j
public class FeeCategoryController {

    private final FeeCategoryService feeCategoryService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<FeeCategory>>> getAll() {
        List<FeeCategory> list = feeCategoryService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<FeeCategory>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<FeeCategory> result = feeCategoryService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<FeeCategory>> getById(@PathVariable Long id) {
        return feeCategoryService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<FeeCategory>> create(@RequestBody FeeCategory entity) {
        FeeCategory created = feeCategoryService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("FeeCategory created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<FeeCategory>> update(@PathVariable Long id, @RequestBody FeeCategory entity) {
        FeeCategory updated = feeCategoryService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("FeeCategory updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        feeCategoryService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("FeeCategory deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(feeCategoryService.count()));
    }
}
