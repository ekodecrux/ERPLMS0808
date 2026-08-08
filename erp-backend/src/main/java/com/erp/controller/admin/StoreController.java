package com.erp.controller.admin;
import com.erp.dto.response.ApiResponse;
import com.erp.entity.Item;
import com.erp.service.ItemService;
import lombok.RequiredArgsConstructor;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;
import java.util.List;
@RestController
@RequestMapping({"/api/v1/admin/store", "/api/v1/store"})
@RequiredArgsConstructor
public class StoreController {
    private final ItemService itemService;
    @GetMapping
    public ResponseEntity<ApiResponse<List<Item>>> getAll() {
        return ResponseEntity.ok(ApiResponse.success(itemService.getAll()));
    }
    @PostMapping
    public ResponseEntity<ApiResponse<Item>> create(@RequestBody Item item) {
        return ResponseEntity.ok(ApiResponse.success("Item added to store", itemService.create(item)));
    }
    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        itemService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Item deleted", null));
    }
}
