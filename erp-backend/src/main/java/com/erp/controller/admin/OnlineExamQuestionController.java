package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.OnlineExamQuestion;
import com.erp.service.OnlineExamQuestionService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/online-exam-questions", "/api/v1/online-exam-questions"})
@RequiredArgsConstructor
@Slf4j
public class OnlineExamQuestionController {

    private final OnlineExamQuestionService onlineExamQuestionService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<OnlineExamQuestion>>> getAll() {
        List<OnlineExamQuestion> list = onlineExamQuestionService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<OnlineExamQuestion>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<OnlineExamQuestion> result = onlineExamQuestionService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<OnlineExamQuestion>> getById(@PathVariable Long id) {
        return onlineExamQuestionService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<OnlineExamQuestion>> create(@RequestBody OnlineExamQuestion entity) {
        OnlineExamQuestion created = onlineExamQuestionService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("OnlineExamQuestion created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<OnlineExamQuestion>> update(@PathVariable Long id, @RequestBody OnlineExamQuestion entity) {
        OnlineExamQuestion updated = onlineExamQuestionService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("OnlineExamQuestion updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        onlineExamQuestionService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("OnlineExamQuestion deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(onlineExamQuestionService.count()));
    }
}
