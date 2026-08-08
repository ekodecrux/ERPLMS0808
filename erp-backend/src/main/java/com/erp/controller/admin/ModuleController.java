package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Module;
import com.erp.service.ModuleService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/modules", "/api/v1/modules"})
@RequiredArgsConstructor
@Slf4j
public class ModuleController {

    private final ModuleService moduleService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Module>>> getAll() {
        List<Module> list = moduleService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<Module>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<Module> result = moduleService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Module>> getById(@PathVariable Long id) {
        return moduleService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Module>> create(@RequestBody Module entity) {
        Module created = moduleService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("Module created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Module>> update(@PathVariable Long id, @RequestBody Module entity) {
        Module updated = moduleService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("Module updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        moduleService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Module deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(moduleService.count()));
    }
}
