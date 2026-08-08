package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.UserLog;
import com.erp.service.UserLogService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/userLog", "/api/v1/userLog"})
@RequiredArgsConstructor
@Slf4j
public class UserLogController {

    private final UserLogService userLogService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<UserLog>>> getAll() {
        List<UserLog> list = userLogService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<UserLog>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<UserLog> result = userLogService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<UserLog>> getById(@PathVariable Long id) {
        return userLogService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<UserLog>> create(@RequestBody UserLog entity) {
        UserLog created = userLogService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("UserLog created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<UserLog>> update(@PathVariable Long id, @RequestBody UserLog entity) {
        UserLog updated = userLogService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("UserLog updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        userLogService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("UserLog deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(userLogService.count()));
    }
}
