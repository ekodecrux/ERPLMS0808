package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ItemStore;
import com.erp.service.ItemStoreService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/item-stores", "/api/v1/item-stores"})
@RequiredArgsConstructor
@Slf4j
public class ItemStoreController {

    private final ItemStoreService itemStoreService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<ItemStore>>> getAll() {
        List<ItemStore> list = itemStoreService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<ItemStore>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<ItemStore> result = itemStoreService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<ItemStore>> getById(@PathVariable Long id) {
        return itemStoreService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<ItemStore>> create(@RequestBody ItemStore entity) {
        ItemStore created = itemStoreService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("ItemStore created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<ItemStore>> update(@PathVariable Long id, @RequestBody ItemStore entity) {
        ItemStore updated = itemStoreService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("ItemStore updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        itemStoreService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("ItemStore deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(itemStoreService.count()));
    }
}
