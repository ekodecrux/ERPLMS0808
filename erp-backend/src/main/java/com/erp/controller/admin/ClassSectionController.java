package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ClassSection;
import com.erp.service.ClassSectionService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/class-sections", "/api/v1/class-sections"})
@RequiredArgsConstructor
@Slf4j
public class ClassSectionController {

    private final ClassSectionService classSectionService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<ClassSection>>> getAll() {
        List<ClassSection> list = classSectionService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<ClassSection>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<ClassSection> result = classSectionService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<ClassSection>> getById(@PathVariable Long id) {
        return classSectionService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<ClassSection>> create(@RequestBody ClassSection entity) {
        ClassSection created = classSectionService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("ClassSection created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<ClassSection>> update(@PathVariable Long id, @RequestBody ClassSection entity) {
        ClassSection updated = classSectionService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("ClassSection updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        classSectionService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("ClassSection deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(classSectionService.count()));
    }
}
