package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.UserPermission;
import com.erp.service.UserPermissionService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/userPermission", "/api/v1/userPermission"})
@RequiredArgsConstructor
@Slf4j
public class UserPermissionController {

    private final UserPermissionService userPermissionService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<UserPermission>>> getAll() {
        List<UserPermission> list = userPermissionService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<UserPermission>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<UserPermission> result = userPermissionService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<UserPermission>> getById(@PathVariable Long id) {
        return userPermissionService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<UserPermission>> create(@RequestBody UserPermission entity) {
        UserPermission created = userPermissionService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("UserPermission created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<UserPermission>> update(@PathVariable Long id, @RequestBody UserPermission entity) {
        UserPermission updated = userPermissionService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("UserPermission updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        userPermissionService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("UserPermission deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(userPermissionService.count()));
    }
}
