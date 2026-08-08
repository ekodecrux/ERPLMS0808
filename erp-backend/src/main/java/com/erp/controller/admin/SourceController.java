package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Source;
import com.erp.service.SourceService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/sources", "/api/v1/sources"})
@RequiredArgsConstructor
@Slf4j
public class SourceController {

    private final SourceService sourceService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Source>>> getAll() {
        List<Source> list = sourceService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<Source>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<Source> result = sourceService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Source>> getById(@PathVariable Long id) {
        return sourceService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Source>> create(@RequestBody Source entity) {
        Source created = sourceService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("Source created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Source>> update(@PathVariable Long id, @RequestBody Source entity) {
        Source updated = sourceService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("Source updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        sourceService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Source deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(sourceService.count()));
    }
}
