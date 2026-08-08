package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.FeeMaster;
import com.erp.service.FeeMasterService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/fee-masters", "/api/v1/fee-masters"})
@RequiredArgsConstructor
@Slf4j
public class FeeMasterController {

    private final FeeMasterService feeMasterService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<FeeMaster>>> getAll() {
        List<FeeMaster> list = feeMasterService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<FeeMaster>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<FeeMaster> result = feeMasterService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<FeeMaster>> getById(@PathVariable Long id) {
        return feeMasterService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<FeeMaster>> create(@RequestBody FeeMaster entity) {
        FeeMaster created = feeMasterService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("FeeMaster created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<FeeMaster>> update(@PathVariable Long id, @RequestBody FeeMaster entity) {
        FeeMaster updated = feeMasterService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("FeeMaster updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        feeMasterService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("FeeMaster deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(feeMasterService.count()));
    }
}
