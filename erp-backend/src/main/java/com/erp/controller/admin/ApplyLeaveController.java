package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ApplyLeave;
import com.erp.service.ApplyLeaveService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/apply-leave", "/api/v1/apply-leave"})
@RequiredArgsConstructor
@Slf4j
public class ApplyLeaveController {

    private final ApplyLeaveService applyLeaveService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<ApplyLeave>>> getAll() {
        List<ApplyLeave> list = applyLeaveService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<ApplyLeave>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<ApplyLeave> result = applyLeaveService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<ApplyLeave>> getById(@PathVariable Long id) {
        return applyLeaveService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<ApplyLeave>> create(@RequestBody ApplyLeave entity) {
        ApplyLeave created = applyLeaveService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("ApplyLeave created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<ApplyLeave>> update(@PathVariable Long id, @RequestBody ApplyLeave entity) {
        ApplyLeave updated = applyLeaveService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("ApplyLeave updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        applyLeaveService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("ApplyLeave deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(applyLeaveService.count()));
    }
}
