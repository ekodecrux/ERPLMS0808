package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.CustomField;
import com.erp.service.CustomFieldService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/custom-fields", "/api/v1/custom-fields"})
@RequiredArgsConstructor
@Slf4j
public class CustomFieldController {

    private final CustomFieldService customFieldService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<CustomField>>> getAll() {
        List<CustomField> list = customFieldService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<CustomField>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<CustomField> result = customFieldService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<CustomField>> getById(@PathVariable Long id) {
        return customFieldService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<CustomField>> create(@RequestBody CustomField entity) {
        CustomField created = customFieldService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("CustomField created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<CustomField>> update(@PathVariable Long id, @RequestBody CustomField entity) {
        CustomField updated = customFieldService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("CustomField updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        customFieldService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("CustomField deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(customFieldService.count()));
    }
}
