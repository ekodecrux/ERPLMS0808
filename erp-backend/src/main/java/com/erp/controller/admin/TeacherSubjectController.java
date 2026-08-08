package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.TeacherSubject;
import com.erp.service.TeacherSubjectService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/teacher-subjects", "/api/v1/teacher-subjects"})
@RequiredArgsConstructor
@Slf4j
public class TeacherSubjectController {

    private final TeacherSubjectService teacherSubjectService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<TeacherSubject>>> getAll() {
        List<TeacherSubject> list = teacherSubjectService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<TeacherSubject>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<TeacherSubject> result = teacherSubjectService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<TeacherSubject>> getById(@PathVariable Long id) {
        return teacherSubjectService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<TeacherSubject>> create(@RequestBody TeacherSubject entity) {
        TeacherSubject created = teacherSubjectService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("TeacherSubject created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<TeacherSubject>> update(@PathVariable Long id, @RequestBody TeacherSubject entity) {
        TeacherSubject updated = teacherSubjectService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("TeacherSubject updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        teacherSubjectService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("TeacherSubject deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(teacherSubjectService.count()));
    }
}
