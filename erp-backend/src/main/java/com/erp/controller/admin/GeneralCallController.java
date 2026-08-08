package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.GeneralCall;
import com.erp.service.GeneralCallService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/general-call", "/api/v1/general-call"})
@RequiredArgsConstructor
@Slf4j
public class GeneralCallController {

    private final GeneralCallService generalCallService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<GeneralCall>>> getAll() {
        List<GeneralCall> list = generalCallService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<GeneralCall>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<GeneralCall> result = generalCallService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<GeneralCall>> getById(@PathVariable Long id) {
        return generalCallService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<GeneralCall>> create(@RequestBody GeneralCall entity) {
        GeneralCall created = generalCallService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("GeneralCall created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<GeneralCall>> update(@PathVariable Long id, @RequestBody GeneralCall entity) {
        GeneralCall updated = generalCallService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("GeneralCall updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        generalCallService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("GeneralCall deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(generalCallService.count()));
    }
}
