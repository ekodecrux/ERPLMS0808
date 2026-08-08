package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.FeeDeposit;
import com.erp.entity.StudentFee;
import com.erp.service.StudentFeeService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;
import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/student-fees", "/api/v1/student-fees"})
@RequiredArgsConstructor
@Slf4j
public class StudentFeeController {

    private final StudentFeeService studentFeeService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<StudentFee>>> getAll() {
        return ResponseEntity.ok(ApiResponse.success(studentFeeService.getAll()));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<StudentFee>> getById(@PathVariable Long id) {
        return ResponseEntity.ok(ApiResponse.success(studentFeeService.getById(id).orElseThrow()));
    }

    @PostMapping
    public ResponseEntity<ApiResponse<StudentFee>> create(@RequestBody StudentFee entity) {
        return ResponseEntity.ok(ApiResponse.success(studentFeeService.create(entity)));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<StudentFee>> update(@PathVariable Long id, @RequestBody StudentFee entity) {
        return ResponseEntity.ok(ApiResponse.success(studentFeeService.update(id, entity)));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<String>> delete(@PathVariable Long id) {
        studentFeeService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Deleted successfully", null));
    }

    @GetMapping("/deposits/{studentId}")
    public ResponseEntity<ApiResponse<List<FeeDeposit>>> getDeposits(@PathVariable Long studentId) {
        return ResponseEntity.ok(ApiResponse.success(studentFeeService.getDeposits(studentId)));
    }
}
