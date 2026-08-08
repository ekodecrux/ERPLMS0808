package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.DisableReason;
import com.erp.service.DisableReasonService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/disable-reasons", "/api/v1/disable-reasons"})
@RequiredArgsConstructor
@Slf4j
public class DisableReasonController {

    private final DisableReasonService disableReasonService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<DisableReason>>> getAll() {
        List<DisableReason> list = disableReasonService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<DisableReason>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<DisableReason> result = disableReasonService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<DisableReason>> getById(@PathVariable Long id) {
        return disableReasonService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<DisableReason>> create(@RequestBody DisableReason entity) {
        DisableReason created = disableReasonService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("DisableReason created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<DisableReason>> update(@PathVariable Long id, @RequestBody DisableReason entity) {
        DisableReason updated = disableReasonService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("DisableReason updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        disableReasonService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("DisableReason deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(disableReasonService.count()));
    }
}
