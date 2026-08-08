package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.OnlineExamResult;
import com.erp.service.OnlineExamResultService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/online-exam-results", "/api/v1/online-exam-results"})
@RequiredArgsConstructor
@Slf4j
public class OnlineExamResultController {

    private final OnlineExamResultService onlineExamResultService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<OnlineExamResult>>> getAll() {
        List<OnlineExamResult> list = onlineExamResultService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<OnlineExamResult>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<OnlineExamResult> result = onlineExamResultService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<OnlineExamResult>> getById(@PathVariable Long id) {
        return onlineExamResultService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<OnlineExamResult>> create(@RequestBody OnlineExamResult entity) {
        OnlineExamResult created = onlineExamResultService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("OnlineExamResult created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<OnlineExamResult>> update(@PathVariable Long id, @RequestBody OnlineExamResult entity) {
        OnlineExamResult updated = onlineExamResultService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("OnlineExamResult updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        onlineExamResultService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("OnlineExamResult deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(onlineExamResultService.count()));
    }
}
