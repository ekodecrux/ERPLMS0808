package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.VisitorPurpose;
import com.erp.service.VisitorPurposeService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/visitor-purposes", "/api/v1/visitor-purposes"})
@RequiredArgsConstructor
@Slf4j
public class VisitorPurposeController {

    private final VisitorPurposeService visitorPurposeService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<VisitorPurpose>>> getAll() {
        List<VisitorPurpose> list = visitorPurposeService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<VisitorPurpose>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<VisitorPurpose> result = visitorPurposeService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<VisitorPurpose>> getById(@PathVariable Long id) {
        return visitorPurposeService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<VisitorPurpose>> create(@RequestBody VisitorPurpose entity) {
        VisitorPurpose created = visitorPurposeService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("VisitorPurpose created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<VisitorPurpose>> update(@PathVariable Long id, @RequestBody VisitorPurpose entity) {
        VisitorPurpose updated = visitorPurposeService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("VisitorPurpose updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        visitorPurposeService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("VisitorPurpose deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(visitorPurposeService.count()));
    }
}
