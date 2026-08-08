package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.LeaveType;
import com.erp.service.LeaveTypeService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/leave-types", "/api/v1/leave-types"})
@RequiredArgsConstructor
@Slf4j
public class LeaveTypeController {

    private final LeaveTypeService leaveTypeService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<LeaveType>>> getAll() {
        List<LeaveType> list = leaveTypeService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<LeaveType>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<LeaveType> result = leaveTypeService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<LeaveType>> getById(@PathVariable Long id) {
        return leaveTypeService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<LeaveType>> create(@RequestBody LeaveType entity) {
        LeaveType created = leaveTypeService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("LeaveType created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<LeaveType>> update(@PathVariable Long id, @RequestBody LeaveType entity) {
        LeaveType updated = leaveTypeService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("LeaveType updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        leaveTypeService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("LeaveType deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(leaveTypeService.count()));
    }
}
