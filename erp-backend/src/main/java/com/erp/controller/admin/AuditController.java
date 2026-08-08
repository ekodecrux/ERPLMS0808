package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Audit;
import com.erp.service.AuditService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/audit", "/api/v1/audit"})
@RequiredArgsConstructor
@Slf4j
public class AuditController {

    private final AuditService auditService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Audit>>> getAll() {
        List<Audit> list = auditService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<Audit>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<Audit> result = auditService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Audit>> getById(@PathVariable Long id) {
        return auditService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Audit>> create(@RequestBody Audit entity) {
        Audit created = auditService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("Audit created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Audit>> update(@PathVariable Long id, @RequestBody Audit entity) {
        Audit updated = auditService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("Audit updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        auditService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Audit deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(auditService.count()));
    }
}
