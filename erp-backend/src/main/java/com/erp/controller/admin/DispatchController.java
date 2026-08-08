package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Dispatch;
import com.erp.service.DispatchService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/dispatch", "/api/v1/dispatch"})
@RequiredArgsConstructor
@Slf4j
public class DispatchController {

    private final DispatchService dispatchService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Dispatch>>> getAll() {
        List<Dispatch> list = dispatchService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<Dispatch>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<Dispatch> result = dispatchService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Dispatch>> getById(@PathVariable Long id) {
        return dispatchService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Dispatch>> create(@RequestBody Dispatch entity) {
        Dispatch created = dispatchService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("Dispatch created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Dispatch>> update(@PathVariable Long id, @RequestBody Dispatch entity) {
        Dispatch updated = dispatchService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("Dispatch updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        dispatchService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Dispatch deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(dispatchService.count()));
    }
}
