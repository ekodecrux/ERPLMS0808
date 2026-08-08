package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Sync;
import com.erp.service.SyncService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/sync", "/api/v1/sync"})
@RequiredArgsConstructor
@Slf4j
public class SyncController {

    private final SyncService syncService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Sync>>> getAll() {
        List<Sync> list = syncService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<Sync>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<Sync> result = syncService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Sync>> getById(@PathVariable Long id) {
        return syncService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Sync>> create(@RequestBody Sync entity) {
        Sync created = syncService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("Sync created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Sync>> update(@PathVariable Long id, @RequestBody Sync entity) {
        Sync updated = syncService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("Sync updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        syncService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Sync deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(syncService.count()));
    }
}
