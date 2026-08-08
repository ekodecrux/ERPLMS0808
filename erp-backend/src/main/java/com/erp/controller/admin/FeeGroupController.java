package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.FeeGroup;
import com.erp.service.FeeGroupService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/fee-groups", "/api/v1/fee-groups"})
@RequiredArgsConstructor
@Slf4j
public class FeeGroupController {

    private final FeeGroupService feeGroupService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<FeeGroup>>> getAll() {
        List<FeeGroup> list = feeGroupService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<FeeGroup>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<FeeGroup> result = feeGroupService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<FeeGroup>> getById(@PathVariable Long id) {
        return feeGroupService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<FeeGroup>> create(@RequestBody FeeGroup entity) {
        FeeGroup created = feeGroupService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("FeeGroup created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<FeeGroup>> update(@PathVariable Long id, @RequestBody FeeGroup entity) {
        FeeGroup updated = feeGroupService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("FeeGroup updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        feeGroupService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("FeeGroup deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(feeGroupService.count()));
    }
}
