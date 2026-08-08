package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.StudentEditField;
import com.erp.service.StudentEditFieldService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/student-edit-fields", "/api/v1/student-edit-fields"})
@RequiredArgsConstructor
@Slf4j
public class StudentEditFieldController {

    private final StudentEditFieldService studentEditFieldService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<StudentEditField>>> getAll() {
        List<StudentEditField> list = studentEditFieldService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<StudentEditField>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<StudentEditField> result = studentEditFieldService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<StudentEditField>> getById(@PathVariable Long id) {
        return studentEditFieldService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<StudentEditField>> create(@RequestBody StudentEditField entity) {
        StudentEditField created = studentEditFieldService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("StudentEditField created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<StudentEditField>> update(@PathVariable Long id, @RequestBody StudentEditField entity) {
        StudentEditField updated = studentEditFieldService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("StudentEditField updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        studentEditFieldService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("StudentEditField deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(studentEditFieldService.count()));
    }
}
