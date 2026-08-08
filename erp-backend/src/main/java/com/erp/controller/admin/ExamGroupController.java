package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ExamGroup;
import com.erp.service.ExamGroupService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/exam-groups", "/api/v1/exam-groups"})
@RequiredArgsConstructor
@Slf4j
public class ExamGroupController {

    private final ExamGroupService examGroupService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<ExamGroup>>> getAll() {
        List<ExamGroup> list = examGroupService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<ExamGroup>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<ExamGroup> result = examGroupService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<ExamGroup>> getById(@PathVariable Long id) {
        return examGroupService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<ExamGroup>> create(@RequestBody ExamGroup entity) {
        ExamGroup created = examGroupService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("ExamGroup created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<ExamGroup>> update(@PathVariable Long id, @RequestBody ExamGroup entity) {
        ExamGroup updated = examGroupService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("ExamGroup updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        examGroupService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("ExamGroup deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(examGroupService.count()));
    }
}
