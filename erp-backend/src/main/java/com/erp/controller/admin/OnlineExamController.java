package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.OnlineExam;
import com.erp.service.OnlineExamService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/online-exams", "/api/v1/online-exams"})
@RequiredArgsConstructor
@Slf4j
public class OnlineExamController {

    private final OnlineExamService onlineExamService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<OnlineExam>>> getAll() {
        List<OnlineExam> list = onlineExamService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<OnlineExam>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<OnlineExam> result = onlineExamService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<OnlineExam>> getById(@PathVariable Long id) {
        return onlineExamService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<OnlineExam>> create(@RequestBody OnlineExam entity) {
        OnlineExam created = onlineExamService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("OnlineExam created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<OnlineExam>> update(@PathVariable Long id, @RequestBody OnlineExam entity) {
        OnlineExam updated = onlineExamService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("OnlineExam updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        onlineExamService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("OnlineExam deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(onlineExamService.count()));
    }
}
