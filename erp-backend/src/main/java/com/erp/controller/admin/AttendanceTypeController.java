package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.AttendanceType;
import com.erp.service.AttendanceTypeService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/attendance-types", "/api/v1/attendance-types"})
@RequiredArgsConstructor
@Slf4j
public class AttendanceTypeController {

    private final AttendanceTypeService attendanceTypeService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<AttendanceType>>> getAll() {
        List<AttendanceType> list = attendanceTypeService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<AttendanceType>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<AttendanceType> result = attendanceTypeService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<AttendanceType>> getById(@PathVariable Long id) {
        return attendanceTypeService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<AttendanceType>> create(@RequestBody AttendanceType entity) {
        AttendanceType created = attendanceTypeService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("AttendanceType created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<AttendanceType>> update(@PathVariable Long id, @RequestBody AttendanceType entity) {
        AttendanceType updated = attendanceTypeService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("AttendanceType updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        attendanceTypeService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("AttendanceType deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(attendanceTypeService.count()));
    }
}
