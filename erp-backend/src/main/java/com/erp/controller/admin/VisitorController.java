package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Visitor;
import com.erp.service.VisitorService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/visitors", "/api/v1/visitors"})
@RequiredArgsConstructor
@Slf4j
public class VisitorController {

    private final VisitorService visitorService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Visitor>>> getAll() {
        List<Visitor> list = visitorService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<Visitor>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<Visitor> result = visitorService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Visitor>> getById(@PathVariable Long id) {
        return visitorService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Visitor>> create(@RequestBody Visitor entity) {
        Visitor created = visitorService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("Visitor created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Visitor>> update(@PathVariable Long id, @RequestBody Visitor entity) {
        Visitor updated = visitorService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("Visitor updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        visitorService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Visitor deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(visitorService.count()));
    }
}
