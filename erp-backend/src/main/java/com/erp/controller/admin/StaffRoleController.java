package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.StaffRole;
import com.erp.service.StaffRoleService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/staff-roles", "/api/v1/staff-roles"})
@RequiredArgsConstructor
@Slf4j
public class StaffRoleController {

    private final StaffRoleService staffRoleService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<StaffRole>>> getAll() {
        List<StaffRole> list = staffRoleService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<StaffRole>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<StaffRole> result = staffRoleService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<StaffRole>> getById(@PathVariable Long id) {
        return staffRoleService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<StaffRole>> create(@RequestBody StaffRole entity) {
        StaffRole created = staffRoleService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("StaffRole created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<StaffRole>> update(@PathVariable Long id, @RequestBody StaffRole entity) {
        StaffRole updated = staffRoleService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("StaffRole updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        staffRoleService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("StaffRole deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(staffRoleService.count()));
    }
}
