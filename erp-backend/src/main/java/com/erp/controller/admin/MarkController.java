package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Mark;
import com.erp.service.MarkService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/marks", "/api/v1/marks"})
@RequiredArgsConstructor
@Slf4j
public class MarkController {

    private final MarkService markService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Mark>>> getAll() {
        List<Mark> list = markService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<Mark>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<Mark> result = markService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Mark>> getById(@PathVariable Long id) {
        return markService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Mark>> create(@RequestBody Mark entity) {
        Mark created = markService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("Mark created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Mark>> update(@PathVariable Long id, @RequestBody Mark entity) {
        Mark updated = markService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("Mark updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        markService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Mark deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(markService.count()));
    }
}
