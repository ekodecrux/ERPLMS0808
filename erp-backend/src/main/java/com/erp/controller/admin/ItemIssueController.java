package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ItemIssue;
import com.erp.service.ItemIssueService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/item-issues", "/api/v1/item-issues"})
@RequiredArgsConstructor
@Slf4j
public class ItemIssueController {

    private final ItemIssueService itemIssueService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<ItemIssue>>> getAll() {
        List<ItemIssue> list = itemIssueService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<ItemIssue>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<ItemIssue> result = itemIssueService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<ItemIssue>> getById(@PathVariable Long id) {
        return itemIssueService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<ItemIssue>> create(@RequestBody ItemIssue entity) {
        ItemIssue created = itemIssueService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("ItemIssue created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<ItemIssue>> update(@PathVariable Long id, @RequestBody ItemIssue entity) {
        ItemIssue updated = itemIssueService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("ItemIssue updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        itemIssueService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("ItemIssue deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(itemIssueService.count()));
    }
}
