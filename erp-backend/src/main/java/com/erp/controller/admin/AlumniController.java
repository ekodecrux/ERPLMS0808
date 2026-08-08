package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Alumni;
import com.erp.service.AlumniService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/alumni", "/api/v1/alumni"})
@RequiredArgsConstructor
@Slf4j
public class AlumniController {

    private final AlumniService alumniService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Alumni>>> getAll() {
        List<Alumni> list = alumniService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<Alumni>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<Alumni> result = alumniService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Alumni>> getById(@PathVariable Long id) {
        return alumniService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Alumni>> create(@RequestBody Alumni entity) {
        Alumni created = alumniService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("Alumni created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Alumni>> update(@PathVariable Long id, @RequestBody Alumni entity) {
        Alumni updated = alumniService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("Alumni updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        alumniService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Alumni deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(alumniService.count()));
    }
}
