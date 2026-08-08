package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.RolePermission;
import com.erp.service.RolePermissionService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/role-permissions", "/api/v1/role-permissions"})
@RequiredArgsConstructor
@Slf4j
public class RolePermissionController {

    private final RolePermissionService rolePermissionService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<RolePermission>>> getAll() {
        List<RolePermission> list = rolePermissionService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<RolePermission>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<RolePermission> result = rolePermissionService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<RolePermission>> getById(@PathVariable Long id) {
        return rolePermissionService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<RolePermission>> create(@RequestBody RolePermission entity) {
        RolePermission created = rolePermissionService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("RolePermission created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<RolePermission>> update(@PathVariable Long id, @RequestBody RolePermission entity) {
        RolePermission updated = rolePermissionService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("RolePermission updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        rolePermissionService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("RolePermission deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(rolePermissionService.count()));
    }
}
