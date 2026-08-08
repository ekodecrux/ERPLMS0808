package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ExtraFeeType;
import com.erp.service.ExtraFeeTypeService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/extra-fee-types", "/api/v1/extra-fee-types"})
@RequiredArgsConstructor
@Slf4j
public class ExtraFeeTypeController {

    private final ExtraFeeTypeService extraFeeTypeService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<ExtraFeeType>>> getAll() {
        List<ExtraFeeType> list = extraFeeTypeService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<ExtraFeeType>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<ExtraFeeType> result = extraFeeTypeService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<ExtraFeeType>> getById(@PathVariable Long id) {
        return extraFeeTypeService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<ExtraFeeType>> create(@RequestBody ExtraFeeType entity) {
        ExtraFeeType created = extraFeeTypeService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("ExtraFeeType created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<ExtraFeeType>> update(@PathVariable Long id, @RequestBody ExtraFeeType entity) {
        ExtraFeeType updated = extraFeeTypeService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("ExtraFeeType updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        extraFeeTypeService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("ExtraFeeType deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(extraFeeTypeService.count()));
    }
}
