package com.erp.controller.students;

import com.erp.dto.response.ApiResponse;
import com.erp.service.FeeDepositService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;
import java.util.Map;

@RestController
@RequestMapping({"/api/v1/admin/students/payments", "/api/v1/students/payments"})
@RequiredArgsConstructor
@Slf4j
public class StudentPaymentController {

    private final FeeDepositService feeDepositService;

    @GetMapping("/list")
    public ResponseEntity<ApiResponse<Object>> getPaymentList() {
        return ResponseEntity.ok(ApiResponse.success((Object) feeDepositService.getAll()));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Object>> getById(@PathVariable Long id) {
        return ResponseEntity.ok(ApiResponse.success((Object) feeDepositService.getById(id).orElse(null)));
    }

    @PostMapping("/pay")
    public ResponseEntity<ApiResponse<Object>> payFee(@RequestBody Map<String, Object> request) {
        return ResponseEntity.ok(ApiResponse.success((Object) Map.of("status", "success", "message", "Payment processed")));
    }

    @GetMapping("/history")
    public ResponseEntity<ApiResponse<Object>> getPaymentHistory() {
        return ResponseEntity.ok(ApiResponse.success((Object) feeDepositService.getAll()));
    }
}
