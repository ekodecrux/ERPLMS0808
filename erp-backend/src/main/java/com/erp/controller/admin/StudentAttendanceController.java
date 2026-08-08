package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.StudentAttendance;
import com.erp.service.StudentAttendanceService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;
import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/attendances", "/api/v1/attendances"})
@RequiredArgsConstructor
@Slf4j
public class StudentAttendanceController {

    private final StudentAttendanceService studentAttendanceService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<StudentAttendance>>> getAll() {
        return ResponseEntity.ok(ApiResponse.success(studentAttendanceService.getAll()));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Object>> getById(@PathVariable Long id) {
        return ResponseEntity.ok(ApiResponse.success((Object) studentAttendanceService.getById(id).orElse(null)));
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Object>> create(@RequestBody StudentAttendance entity) {
        return ResponseEntity.ok(ApiResponse.success((Object) studentAttendanceService.create(entity)));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Object>> update(@PathVariable Long id, @RequestBody StudentAttendance entity) {
        return ResponseEntity.ok(ApiResponse.success((Object) studentAttendanceService.update(id, entity)));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<String>> delete(@PathVariable Long id) {
        studentAttendanceService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Deleted successfully", null));
    }
}
