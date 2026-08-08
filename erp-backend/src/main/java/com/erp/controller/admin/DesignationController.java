package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Designation;
import com.erp.service.DesignationService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/designations", "/api/v1/designations"})
@RequiredArgsConstructor
@Slf4j
public class DesignationController {

    private final DesignationService designationService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Designation>>> getAll() {
        List<Designation> list = designationService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<Designation>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<Designation> result = designationService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Designation>> getById(@PathVariable Long id) {
        return designationService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Designation>> create(@RequestBody Designation entity) {
        Designation created = designationService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("Designation created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Designation>> update(@PathVariable Long id, @RequestBody Designation entity) {
        Designation updated = designationService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("Designation updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        designationService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Designation deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(designationService.count()));
    }
}
