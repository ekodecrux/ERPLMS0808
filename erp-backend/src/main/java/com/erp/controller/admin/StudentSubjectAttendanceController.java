package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.StudentSubjectAttendance;
import com.erp.service.StudentSubjectAttendanceService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/student-subject-attendance", "/api/v1/student-subject-attendance"})
@RequiredArgsConstructor
@Slf4j
public class StudentSubjectAttendanceController {

    private final StudentSubjectAttendanceService studentSubjectAttendanceService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<StudentSubjectAttendance>>> getAll() {
        List<StudentSubjectAttendance> list = studentSubjectAttendanceService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<StudentSubjectAttendance>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<StudentSubjectAttendance> result = studentSubjectAttendanceService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<StudentSubjectAttendance>> getById(@PathVariable Long id) {
        return studentSubjectAttendanceService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<StudentSubjectAttendance>> create(@RequestBody StudentSubjectAttendance entity) {
        StudentSubjectAttendance created = studentSubjectAttendanceService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("StudentSubjectAttendance created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<StudentSubjectAttendance>> update(@PathVariable Long id, @RequestBody StudentSubjectAttendance entity) {
        StudentSubjectAttendance updated = studentSubjectAttendanceService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("StudentSubjectAttendance updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        studentSubjectAttendanceService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("StudentSubjectAttendance deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(studentSubjectAttendanceService.count()));
    }
}
