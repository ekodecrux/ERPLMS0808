package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Homework;
import com.erp.service.HomeworkService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping("/api/v1/admin/homework")
@RequiredArgsConstructor
@Slf4j
public class HomeworkController {

    private final HomeworkService homeworkService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Homework>>> getAll() {
        List<Homework> list = homeworkService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<Homework>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<Homework> result = homeworkService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Homework>> getById(@PathVariable Long id) {
        return homeworkService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Homework>> create(@RequestBody Homework entity) {
        Homework created = homeworkService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("Homework created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Homework>> update(@PathVariable Long id, @RequestBody Homework entity) {
        Homework updated = homeworkService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("Homework updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        homeworkService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Homework deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(homeworkService.count()));
    }
}
