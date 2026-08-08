package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ComplaintType;
import com.erp.service.ComplaintTypeService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/complaint-types", "/api/v1/complaint-types"})
@RequiredArgsConstructor
@Slf4j
public class ComplaintTypeController {

    private final ComplaintTypeService complaintTypeService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<ComplaintType>>> getAll() {
        List<ComplaintType> list = complaintTypeService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<ComplaintType>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<ComplaintType> result = complaintTypeService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<ComplaintType>> getById(@PathVariable Long id) {
        return complaintTypeService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<ComplaintType>> create(@RequestBody ComplaintType entity) {
        ComplaintType created = complaintTypeService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("ComplaintType created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<ComplaintType>> update(@PathVariable Long id, @RequestBody ComplaintType entity) {
        ComplaintType updated = complaintTypeService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("ComplaintType updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        complaintTypeService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("ComplaintType deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(complaintTypeService.count()));
    }
}
