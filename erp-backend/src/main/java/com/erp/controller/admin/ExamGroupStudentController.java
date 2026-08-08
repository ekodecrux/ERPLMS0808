package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ExamGroupStudent;
import com.erp.service.ExamGroupStudentService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/exam-group-students", "/api/v1/exam-group-students"})
@RequiredArgsConstructor
@Slf4j
public class ExamGroupStudentController {

    private final ExamGroupStudentService examGroupStudentService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<ExamGroupStudent>>> getAll() {
        List<ExamGroupStudent> list = examGroupStudentService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<ExamGroupStudent>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<ExamGroupStudent> result = examGroupStudentService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<ExamGroupStudent>> getById(@PathVariable Long id) {
        return examGroupStudentService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<ExamGroupStudent>> create(@RequestBody ExamGroupStudent entity) {
        ExamGroupStudent created = examGroupStudentService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("ExamGroupStudent created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<ExamGroupStudent>> update(@PathVariable Long id, @RequestBody ExamGroupStudent entity) {
        ExamGroupStudent updated = examGroupStudentService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("ExamGroupStudent updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        examGroupStudentService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("ExamGroupStudent deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(examGroupStudentService.count()));
    }
}
