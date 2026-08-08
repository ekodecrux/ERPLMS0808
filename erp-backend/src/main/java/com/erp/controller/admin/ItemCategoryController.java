package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ItemCategory;
import com.erp.service.ItemCategoryService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/item-categories", "/api/v1/item-categories"})
@RequiredArgsConstructor
@Slf4j
public class ItemCategoryController {

    private final ItemCategoryService itemCategoryService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<ItemCategory>>> getAll() {
        List<ItemCategory> list = itemCategoryService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<ItemCategory>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<ItemCategory> result = itemCategoryService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<ItemCategory>> getById(@PathVariable Long id) {
        return itemCategoryService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<ItemCategory>> create(@RequestBody ItemCategory entity) {
        ItemCategory created = itemCategoryService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("ItemCategory created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<ItemCategory>> update(@PathVariable Long id, @RequestBody ItemCategory entity) {
        ItemCategory updated = itemCategoryService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("ItemCategory updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        itemCategoryService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("ItemCategory deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(itemCategoryService.count()));
    }
}
