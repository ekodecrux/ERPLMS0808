package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.StudentSubjectGroup;
import com.erp.service.StudentSubjectGroupService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/student-subject-groups", "/api/v1/student-subject-groups"})
@RequiredArgsConstructor
@Slf4j
public class StudentSubjectGroupController {

    private final StudentSubjectGroupService studentSubjectGroupService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<StudentSubjectGroup>>> getAll() {
        List<StudentSubjectGroup> list = studentSubjectGroupService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<StudentSubjectGroup>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<StudentSubjectGroup> result = studentSubjectGroupService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<StudentSubjectGroup>> getById(@PathVariable Long id) {
        return studentSubjectGroupService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<StudentSubjectGroup>> create(@RequestBody StudentSubjectGroup entity) {
        StudentSubjectGroup created = studentSubjectGroupService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("StudentSubjectGroup created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<StudentSubjectGroup>> update(@PathVariable Long id, @RequestBody StudentSubjectGroup entity) {
        StudentSubjectGroup updated = studentSubjectGroupService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("StudentSubjectGroup updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        studentSubjectGroupService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("StudentSubjectGroup deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(studentSubjectGroupService.count()));
    }
}
