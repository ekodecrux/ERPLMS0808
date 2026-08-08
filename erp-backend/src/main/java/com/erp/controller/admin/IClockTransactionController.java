package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.IClockTransaction;
import com.erp.service.IClockTransactionService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/iclock-transactions", "/api/v1/iclock-transactions"})
@RequiredArgsConstructor
@Slf4j
public class IClockTransactionController {

    private final IClockTransactionService iClockTransactionService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<IClockTransaction>>> getAll() {
        List<IClockTransaction> list = iClockTransactionService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<IClockTransaction>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<IClockTransaction> result = iClockTransactionService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<IClockTransaction>> getById(@PathVariable Long id) {
        return iClockTransactionService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<IClockTransaction>> create(@RequestBody IClockTransaction entity) {
        IClockTransaction created = iClockTransactionService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("IClockTransaction created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<IClockTransaction>> update(@PathVariable Long id, @RequestBody IClockTransaction entity) {
        IClockTransaction updated = iClockTransactionService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("IClockTransaction updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        iClockTransactionService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("IClockTransaction deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(iClockTransactionService.count()));
    }
}
