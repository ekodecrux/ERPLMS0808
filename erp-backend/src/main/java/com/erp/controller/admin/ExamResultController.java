package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ExamResult;
import com.erp.service.ExamResultService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/exam-results", "/api/v1/exam-results"})
@RequiredArgsConstructor
@Slf4j
public class ExamResultController {

    private final ExamResultService examResultService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<ExamResult>>> getAll() {
        List<ExamResult> list = examResultService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<ExamResult>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<ExamResult> result = examResultService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<ExamResult>> getById(@PathVariable Long id) {
        return examResultService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<ExamResult>> create(@RequestBody ExamResult entity) {
        ExamResult created = examResultService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("ExamResult created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<ExamResult>> update(@PathVariable Long id, @RequestBody ExamResult entity) {
        ExamResult updated = examResultService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("ExamResult updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        examResultService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("ExamResult deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(examResultService.count()));
    }
}
