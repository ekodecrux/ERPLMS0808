package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Syllabus;
import com.erp.service.SyllabusService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/syllabus", "/api/v1/syllabus"})
@RequiredArgsConstructor
@Slf4j
public class SyllabusController {

    private final SyllabusService syllabusService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Syllabus>>> getAll() {
        List<Syllabus> list = syllabusService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<Syllabus>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<Syllabus> result = syllabusService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Syllabus>> getById(@PathVariable Long id) {
        return syllabusService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Syllabus>> create(@RequestBody Syllabus entity) {
        Syllabus created = syllabusService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("Syllabus created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Syllabus>> update(@PathVariable Long id, @RequestBody Syllabus entity) {
        Syllabus updated = syllabusService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("Syllabus updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        syllabusService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Syllabus deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(syllabusService.count()));
    }
}
