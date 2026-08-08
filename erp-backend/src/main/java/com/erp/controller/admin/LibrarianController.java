package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Librarian;
import com.erp.service.LibrarianService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/librarians", "/api/v1/librarians"})
@RequiredArgsConstructor
@Slf4j
public class LibrarianController {

    private final LibrarianService librarianService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Librarian>>> getAll() {
        List<Librarian> list = librarianService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<Librarian>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<Librarian> result = librarianService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Librarian>> getById(@PathVariable Long id) {
        return librarianService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Librarian>> create(@RequestBody Librarian entity) {
        Librarian created = librarianService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("Librarian created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Librarian>> update(@PathVariable Long id, @RequestBody Librarian entity) {
        Librarian updated = librarianService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("Librarian updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        librarianService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Librarian deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(librarianService.count()));
    }
}
