package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.FeeType;
import com.erp.service.FeeTypeService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/fee-types", "/api/v1/fee-types"})
@RequiredArgsConstructor
@Slf4j
public class FeeTypeController {

    private final FeeTypeService feeTypeService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<FeeType>>> getAll() {
        List<FeeType> list = feeTypeService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<FeeType>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<FeeType> result = feeTypeService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<FeeType>> getById(@PathVariable Long id) {
        return feeTypeService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<FeeType>> create(@RequestBody FeeType entity) {
        FeeType created = feeTypeService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("FeeType created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<FeeType>> update(@PathVariable Long id, @RequestBody FeeType entity) {
        FeeType updated = feeTypeService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("FeeType updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        feeTypeService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("FeeType deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(feeTypeService.count()));
    }
}
