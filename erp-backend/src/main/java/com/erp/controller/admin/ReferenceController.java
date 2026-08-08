package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Reference;
import com.erp.service.ReferenceService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/references", "/api/v1/references"})
@RequiredArgsConstructor
@Slf4j
public class ReferenceController {

    private final ReferenceService referenceService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Reference>>> getAll() {
        List<Reference> list = referenceService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<Reference>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<Reference> result = referenceService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Reference>> getById(@PathVariable Long id) {
        return referenceService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Reference>> create(@RequestBody Reference entity) {
        Reference created = referenceService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("Reference created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Reference>> update(@PathVariable Long id, @RequestBody Reference entity) {
        Reference updated = referenceService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("Reference updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        referenceService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Reference deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(referenceService.count()));
    }
}
