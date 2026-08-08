package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.LeaveRequest;
import com.erp.service.LeaveRequestService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/leave-requests", "/api/v1/leave-requests"})
@RequiredArgsConstructor
@Slf4j
public class LeaveRequestController {

    private final LeaveRequestService leaveRequestService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<LeaveRequest>>> getAll() {
        List<LeaveRequest> list = leaveRequestService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<LeaveRequest>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<LeaveRequest> result = leaveRequestService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<LeaveRequest>> getById(@PathVariable Long id) {
        return leaveRequestService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<LeaveRequest>> create(@RequestBody LeaveRequest entity) {
        LeaveRequest created = leaveRequestService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("LeaveRequest created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<LeaveRequest>> update(@PathVariable Long id, @RequestBody LeaveRequest entity) {
        LeaveRequest updated = leaveRequestService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("LeaveRequest updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        leaveRequestService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("LeaveRequest deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(leaveRequestService.count()));
    }
}
