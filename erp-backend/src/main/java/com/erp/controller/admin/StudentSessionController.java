package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.StudentSession;
import com.erp.service.StudentSessionService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/student-sessions", "/api/v1/student-sessions"})
@RequiredArgsConstructor
@Slf4j
public class StudentSessionController {

    private final StudentSessionService studentSessionService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<StudentSession>>> getAll() {
        List<StudentSession> list = studentSessionService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<StudentSession>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<StudentSession> result = studentSessionService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<StudentSession>> getById(@PathVariable Long id) {
        return studentSessionService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<StudentSession>> create(@RequestBody StudentSession entity) {
        StudentSession created = studentSessionService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("StudentSession created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<StudentSession>> update(@PathVariable Long id, @RequestBody StudentSession entity) {
        StudentSession updated = studentSessionService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("StudentSession updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        studentSessionService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("StudentSession deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(studentSessionService.count()));
    }
}
