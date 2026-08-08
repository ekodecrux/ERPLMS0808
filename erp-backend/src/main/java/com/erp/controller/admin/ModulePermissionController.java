package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ModulePermission;
import com.erp.service.ModulePermissionService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/module-permissions", "/api/v1/module-permissions"})
@RequiredArgsConstructor
@Slf4j
public class ModulePermissionController {

    private final ModulePermissionService modulePermissionService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<ModulePermission>>> getAll() {
        List<ModulePermission> list = modulePermissionService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<ModulePermission>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<ModulePermission> result = modulePermissionService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<ModulePermission>> getById(@PathVariable Long id) {
        return modulePermissionService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<ModulePermission>> create(@RequestBody ModulePermission entity) {
        ModulePermission created = modulePermissionService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("ModulePermission created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<ModulePermission>> update(@PathVariable Long id, @RequestBody ModulePermission entity) {
        ModulePermission updated = modulePermissionService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("ModulePermission updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        modulePermissionService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("ModulePermission deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(modulePermissionService.count()));
    }
}
