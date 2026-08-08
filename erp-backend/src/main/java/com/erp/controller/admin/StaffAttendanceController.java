package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.StaffAttendance;
import com.erp.service.StaffAttendanceService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/staff-attendance", "/api/v1/staff-attendance"})
@RequiredArgsConstructor
@Slf4j
public class StaffAttendanceController {

    private final StaffAttendanceService staffAttendanceService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<StaffAttendance>>> getAll() {
        List<StaffAttendance> list = staffAttendanceService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<StaffAttendance>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<StaffAttendance> result = staffAttendanceService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<StaffAttendance>> getById(@PathVariable Long id) {
        return staffAttendanceService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<StaffAttendance>> create(@RequestBody StaffAttendance entity) {
        StaffAttendance created = staffAttendanceService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("StaffAttendance created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<StaffAttendance>> update(@PathVariable Long id, @RequestBody StaffAttendance entity) {
        StaffAttendance updated = staffAttendanceService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("StaffAttendance updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        staffAttendanceService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("StaffAttendance deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(staffAttendanceService.count()));
    }
}
