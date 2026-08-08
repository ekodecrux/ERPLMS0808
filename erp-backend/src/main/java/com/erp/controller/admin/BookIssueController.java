package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.BookIssue;
import com.erp.service.BookIssueService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/book-issues", "/api/v1/book-issues"})
@RequiredArgsConstructor
@Slf4j
public class BookIssueController {

    private final BookIssueService bookIssueService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<BookIssue>>> getAll() {
        List<BookIssue> list = bookIssueService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<BookIssue>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<BookIssue> result = bookIssueService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<BookIssue>> getById(@PathVariable Long id) {
        return bookIssueService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<BookIssue>> create(@RequestBody BookIssue entity) {
        BookIssue created = bookIssueService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("BookIssue created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<BookIssue>> update(@PathVariable Long id, @RequestBody BookIssue entity) {
        BookIssue updated = bookIssueService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("BookIssue updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        bookIssueService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("BookIssue deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(bookIssueService.count()));
    }
}
