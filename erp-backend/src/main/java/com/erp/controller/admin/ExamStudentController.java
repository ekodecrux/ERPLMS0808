package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ExamStudent;
import com.erp.service.ExamStudentService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/exam-students", "/api/v1/exam-students"})
@RequiredArgsConstructor
@Slf4j
public class ExamStudentController {

    private final ExamStudentService examStudentService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<ExamStudent>>> getAll() {
        List<ExamStudent> list = examStudentService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<ExamStudent>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<ExamStudent> result = examStudentService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<ExamStudent>> getById(@PathVariable Long id) {
        return examStudentService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<ExamStudent>> create(@RequestBody ExamStudent entity) {
        ExamStudent created = examStudentService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("ExamStudent created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<ExamStudent>> update(@PathVariable Long id, @RequestBody ExamStudent entity) {
        ExamStudent updated = examStudentService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("ExamStudent updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        examStudentService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("ExamStudent deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(examStudentService.count()));
    }
}
