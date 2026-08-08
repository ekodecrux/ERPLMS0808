package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Marksheet;
import com.erp.service.MarksheetService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/marksheets", "/api/v1/marksheets"})
@RequiredArgsConstructor
@Slf4j
public class MarksheetController {

    private final MarksheetService marksheetService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Marksheet>>> getAll() {
        List<Marksheet> list = marksheetService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<Marksheet>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<Marksheet> result = marksheetService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Marksheet>> getById(@PathVariable Long id) {
        return marksheetService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Marksheet>> create(@RequestBody Marksheet entity) {
        Marksheet created = marksheetService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("Marksheet created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Marksheet>> update(@PathVariable Long id, @RequestBody Marksheet entity) {
        Marksheet updated = marksheetService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("Marksheet updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        marksheetService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Marksheet deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(marksheetService.count()));
    }
}
