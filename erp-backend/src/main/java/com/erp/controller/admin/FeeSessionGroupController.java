package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.FeeSessionGroup;
import com.erp.service.FeeSessionGroupService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/fee-session-groups", "/api/v1/fee-session-groups"})
@RequiredArgsConstructor
@Slf4j
public class FeeSessionGroupController {

    private final FeeSessionGroupService feeSessionGroupService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<FeeSessionGroup>>> getAll() {
        List<FeeSessionGroup> list = feeSessionGroupService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<FeeSessionGroup>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<FeeSessionGroup> result = feeSessionGroupService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<FeeSessionGroup>> getById(@PathVariable Long id) {
        return feeSessionGroupService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<FeeSessionGroup>> create(@RequestBody FeeSessionGroup entity) {
        FeeSessionGroup created = feeSessionGroupService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("FeeSessionGroup created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<FeeSessionGroup>> update(@PathVariable Long id, @RequestBody FeeSessionGroup entity) {
        FeeSessionGroup updated = feeSessionGroupService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("FeeSessionGroup updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        feeSessionGroupService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("FeeSessionGroup deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(feeSessionGroupService.count()));
    }
}
