package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Grade;
import com.erp.service.GradeService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/grades", "/api/v1/grades"})
@RequiredArgsConstructor
@Slf4j
public class GradeController {

    private final GradeService gradeService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Grade>>> getAll() {
        List<Grade> list = gradeService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<Grade>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<Grade> result = gradeService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Grade>> getById(@PathVariable Long id) {
        return gradeService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Grade>> create(@RequestBody Grade entity) {
        Grade created = gradeService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("Grade created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Grade>> update(@PathVariable Long id, @RequestBody Grade entity) {
        Grade updated = gradeService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("Grade updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        gradeService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Grade deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(gradeService.count()));
    }
}
