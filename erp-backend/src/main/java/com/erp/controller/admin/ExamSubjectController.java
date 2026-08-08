package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ExamSubject;
import com.erp.service.ExamSubjectService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/exam-subjects", "/api/v1/exam-subjects"})
@RequiredArgsConstructor
@Slf4j
public class ExamSubjectController {

    private final ExamSubjectService examSubjectService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<ExamSubject>>> getAll() {
        List<ExamSubject> list = examSubjectService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<ExamSubject>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<ExamSubject> result = examSubjectService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<ExamSubject>> getById(@PathVariable Long id) {
        return examSubjectService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<ExamSubject>> create(@RequestBody ExamSubject entity) {
        ExamSubject created = examSubjectService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("ExamSubject created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<ExamSubject>> update(@PathVariable Long id, @RequestBody ExamSubject entity) {
        ExamSubject updated = examSubjectService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("ExamSubject updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        examSubjectService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("ExamSubject deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(examSubjectService.count()));
    }
}
