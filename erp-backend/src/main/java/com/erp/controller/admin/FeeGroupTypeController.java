package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.FeeGroupType;
import com.erp.service.FeeGroupTypeService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/fee-group-types", "/api/v1/fee-group-types"})
@RequiredArgsConstructor
@Slf4j
public class FeeGroupTypeController {

    private final FeeGroupTypeService feeGroupTypeService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<FeeGroupType>>> getAll() {
        List<FeeGroupType> list = feeGroupTypeService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<FeeGroupType>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<FeeGroupType> result = feeGroupTypeService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<FeeGroupType>> getById(@PathVariable Long id) {
        return feeGroupTypeService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<FeeGroupType>> create(@RequestBody FeeGroupType entity) {
        FeeGroupType created = feeGroupTypeService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("FeeGroupType created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<FeeGroupType>> update(@PathVariable Long id, @RequestBody FeeGroupType entity) {
        FeeGroupType updated = feeGroupTypeService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("FeeGroupType updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        feeGroupTypeService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("FeeGroupType deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(feeGroupTypeService.count()));
    }
}
