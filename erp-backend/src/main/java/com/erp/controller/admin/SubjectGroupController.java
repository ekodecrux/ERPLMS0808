package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.SubjectGroup;
import com.erp.service.SubjectGroupService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/subject-groups", "/api/v1/subject-groups"})
@RequiredArgsConstructor
@Slf4j
public class SubjectGroupController {

    private final SubjectGroupService subjectGroupService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<SubjectGroup>>> getAll() {
        List<SubjectGroup> list = subjectGroupService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<SubjectGroup>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<SubjectGroup> result = subjectGroupService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<SubjectGroup>> getById(@PathVariable Long id) {
        return subjectGroupService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<SubjectGroup>> create(@RequestBody SubjectGroup entity) {
        SubjectGroup created = subjectGroupService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("SubjectGroup created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<SubjectGroup>> update(@PathVariable Long id, @RequestBody SubjectGroup entity) {
        SubjectGroup updated = subjectGroupService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("SubjectGroup updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        subjectGroupService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("SubjectGroup deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(subjectGroupService.count()));
    }
}
