package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.BatchSubject;
import com.erp.service.BatchSubjectService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/batch-subjects", "/api/v1/batch-subjects"})
@RequiredArgsConstructor
@Slf4j
public class BatchSubjectController {

    private final BatchSubjectService batchSubjectService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<BatchSubject>>> getAll() {
        List<BatchSubject> list = batchSubjectService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<BatchSubject>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<BatchSubject> result = batchSubjectService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<BatchSubject>> getById(@PathVariable Long id) {
        return batchSubjectService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<BatchSubject>> create(@RequestBody BatchSubject entity) {
        BatchSubject created = batchSubjectService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("BatchSubject created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<BatchSubject>> update(@PathVariable Long id, @RequestBody BatchSubject entity) {
        BatchSubject updated = batchSubjectService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("BatchSubject updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        batchSubjectService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("BatchSubject deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(batchSubjectService.count()));
    }
}
