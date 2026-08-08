package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ItemStock;
import com.erp.service.ItemStockService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/item-stock", "/api/v1/item-stock"})
@RequiredArgsConstructor
@Slf4j
public class ItemStockController {

    private final ItemStockService itemStockService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<ItemStock>>> getAll() {
        List<ItemStock> list = itemStockService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<ItemStock>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<ItemStock> result = itemStockService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<ItemStock>> getById(@PathVariable Long id) {
        return itemStockService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<ItemStock>> create(@RequestBody ItemStock entity) {
        ItemStock created = itemStockService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("ItemStock created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<ItemStock>> update(@PathVariable Long id, @RequestBody ItemStock entity) {
        ItemStock updated = itemStockService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("ItemStock updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        itemStockService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("ItemStock deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(itemStockService.count()));
    }
}
