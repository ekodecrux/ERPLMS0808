package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ClassTeacher;
import com.erp.service.ClassTeacherService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/class-teachers", "/api/v1/class-teachers"})
@RequiredArgsConstructor
@Slf4j
public class ClassTeacherController {

    private final ClassTeacherService classTeacherService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<ClassTeacher>>> getAll() {
        List<ClassTeacher> list = classTeacherService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<ClassTeacher>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<ClassTeacher> result = classTeacherService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<ClassTeacher>> getById(@PathVariable Long id) {
        return classTeacherService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<ClassTeacher>> create(@RequestBody ClassTeacher entity) {
        ClassTeacher created = classTeacherService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("ClassTeacher created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<ClassTeacher>> update(@PathVariable Long id, @RequestBody ClassTeacher entity) {
        ClassTeacher updated = classTeacherService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("ClassTeacher updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        classTeacherService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("ClassTeacher deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(classTeacherService.count()));
    }
}
