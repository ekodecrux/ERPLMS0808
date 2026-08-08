package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.LibraryManagement;
import com.erp.service.LibraryManagementService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/library-management", "/api/v1/library"})
@RequiredArgsConstructor
@Slf4j
public class LibraryManagementController {

    private final LibraryManagementService libraryManagementService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<LibraryManagement>>> getAll() {
        List<LibraryManagement> list = libraryManagementService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<LibraryManagement>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<LibraryManagement> result = libraryManagementService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<LibraryManagement>> getById(@PathVariable Long id) {
        return libraryManagementService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<LibraryManagement>> create(@RequestBody LibraryManagement entity) {
        LibraryManagement created = libraryManagementService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("LibraryManagement created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<LibraryManagement>> update(@PathVariable Long id, @RequestBody LibraryManagement entity) {
        LibraryManagement updated = libraryManagementService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("LibraryManagement updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        libraryManagementService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("LibraryManagement deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(libraryManagementService.count()));
    }
}
