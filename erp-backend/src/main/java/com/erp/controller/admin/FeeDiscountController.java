package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.FeeDiscount;
import com.erp.service.FeeDiscountService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/fee-discounts", "/api/v1/fee-discounts"})
@RequiredArgsConstructor
@Slf4j
public class FeeDiscountController {

    private final FeeDiscountService feeDiscountService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<FeeDiscount>>> getAll() {
        List<FeeDiscount> list = feeDiscountService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<FeeDiscount>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<FeeDiscount> result = feeDiscountService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<FeeDiscount>> getById(@PathVariable Long id) {
        return feeDiscountService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<FeeDiscount>> create(@RequestBody FeeDiscount entity) {
        FeeDiscount created = feeDiscountService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("FeeDiscount created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<FeeDiscount>> update(@PathVariable Long id, @RequestBody FeeDiscount entity) {
        FeeDiscount updated = feeDiscountService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("FeeDiscount updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        feeDiscountService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("FeeDiscount deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(feeDiscountService.count()));
    }
}
