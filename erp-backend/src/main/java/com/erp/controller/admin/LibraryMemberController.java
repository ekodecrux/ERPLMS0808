package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.LibraryMember;
import com.erp.service.LibraryMemberService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/library-members", "/api/v1/library-members"})
@RequiredArgsConstructor
@Slf4j
public class LibraryMemberController {

    private final LibraryMemberService libraryMemberService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<LibraryMember>>> getAll() {
        List<LibraryMember> list = libraryMemberService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<LibraryMember>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<LibraryMember> result = libraryMemberService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<LibraryMember>> getById(@PathVariable Long id) {
        return libraryMemberService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<LibraryMember>> create(@RequestBody LibraryMember entity) {
        LibraryMember created = libraryMemberService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("LibraryMember created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<LibraryMember>> update(@PathVariable Long id, @RequestBody LibraryMember entity) {
        LibraryMember updated = libraryMemberService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("LibraryMember updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        libraryMemberService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("LibraryMember deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(libraryMemberService.count()));
    }
}
