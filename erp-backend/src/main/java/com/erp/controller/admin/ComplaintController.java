package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Complaint;
import com.erp.service.ComplaintService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/complaints", "/api/v1/complaints"})
@RequiredArgsConstructor
@Slf4j
public class ComplaintController {

    private final ComplaintService complaintService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Complaint>>> getAll() {
        List<Complaint> list = complaintService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<Complaint>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<Complaint> result = complaintService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Complaint>> getById(@PathVariable Long id) {
        return complaintService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Complaint>> create(@RequestBody Complaint entity) {
        Complaint created = complaintService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("Complaint created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Complaint>> update(@PathVariable Long id, @RequestBody Complaint entity) {
        Complaint updated = complaintService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("Complaint updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        complaintService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Complaint deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(complaintService.count()));
    }
}
