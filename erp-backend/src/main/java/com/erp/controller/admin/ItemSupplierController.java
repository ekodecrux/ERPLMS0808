package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ItemSupplier;
import com.erp.service.ItemSupplierService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/item-suppliers", "/api/v1/item-suppliers"})
@RequiredArgsConstructor
@Slf4j
public class ItemSupplierController {

    private final ItemSupplierService itemSupplierService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<ItemSupplier>>> getAll() {
        List<ItemSupplier> list = itemSupplierService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<ItemSupplier>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<ItemSupplier> result = itemSupplierService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<ItemSupplier>> getById(@PathVariable Long id) {
        return itemSupplierService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<ItemSupplier>> create(@RequestBody ItemSupplier entity) {
        ItemSupplier created = itemSupplierService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("ItemSupplier created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<ItemSupplier>> update(@PathVariable Long id, @RequestBody ItemSupplier entity) {
        ItemSupplier updated = itemSupplierService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("ItemSupplier updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        itemSupplierService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("ItemSupplier deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(itemSupplierService.count()));
    }
}
