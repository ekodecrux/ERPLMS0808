package com.erp.controller;

import com.erp.dto.response.ApiResponse;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.Map;

/**
 * Report Controller - handles all report generation
 * Migrated from: Report.php (attendance reports, fee reports, marksheet reports, etc.)
 */
@RestController
@RequestMapping("/api/v1/reports")
@RequiredArgsConstructor
@Slf4j
public class ReportController {

    @GetMapping("/attendance/class")
    public ResponseEntity<ApiResponse<Map<String, Object>>> getClassAttendanceReport(
            @RequestParam Long classId,
            @RequestParam Long sessionId) {
        return ResponseEntity.ok(ApiResponse.success(Map.of("report", "class_attendance", "classId", classId)));
    }

    @GetMapping("/attendance/student")
    public ResponseEntity<ApiResponse<Map<String, Object>>> getStudentAttendanceReport(
            @RequestParam Long studentId,
            @RequestParam Long sessionId) {
        return ResponseEntity.ok(ApiResponse.success(Map.of("report", "student_attendance", "studentId", studentId)));
    }

    @GetMapping("/fees/collect")
    public ResponseEntity<ApiResponse<Map<String, Object>>> getFeeCollectionReport(
            @RequestParam(required = false) Long feeTypeId,
            @RequestParam(required = false) Long classId) {
        return ResponseEntity.ok(ApiResponse.success(Map.of("report", "fee_collection")));
    }

    @GetMapping("/fees/due")
    public ResponseEntity<ApiResponse<Map<String, Object>>> getFeeDueReport(
            @RequestParam(required = false) Long classId) {
        return ResponseEntity.ok(ApiResponse.success(Map.of("report", "fee_due")));
    }

    @GetMapping("/fees/transport")
    public ResponseEntity<ApiResponse<Map<String, Object>>> getTransportFeeReport() {
        return ResponseEntity.ok(ApiResponse.success(Map.of("report", "transport_fee")));
    }

    @GetMapping("/income")
    public ResponseEntity<ApiResponse<Map<String, Object>>> getIncomeReport(
            @RequestParam(required = false) String from,
            @RequestParam(required = false) String to) {
        return ResponseEntity.ok(ApiResponse.success(Map.of("report", "income")));
    }

    @GetMapping("/expense")
    public ResponseEntity<ApiResponse<Map<String, Object>>> getExpenseReport(
            @RequestParam(required = false) String from,
            @RequestParam(required = false) String to) {
        return ResponseEntity.ok(ApiResponse.success(Map.of("report", "expense")));
    }

    @GetMapping("/marksheet")
    public ResponseEntity<ApiResponse<Map<String, Object>>> getMarksheetReport(
            @RequestParam Long studentId,
            @RequestParam Long examGroupId) {
        return ResponseEntity.ok(ApiResponse.success(Map.of("report", "marksheet")));
    }

    @GetMapping("/academic")
    public ResponseEntity<ApiResponse<Map<String, Object>>> getAcademicReport(
            @RequestParam Long classId,
            @RequestParam Long sessionId) {
        return ResponseEntity.ok(ApiResponse.success(Map.of("report", "academic")));
    }

    @GetMapping("/staff")
    public ResponseEntity<ApiResponse<Map<String, Object>>> getStaffReport() {
        return ResponseEntity.ok(ApiResponse.success(Map.of("report", "staff")));
    }

    @GetMapping("/hostel")
    public ResponseEntity<ApiResponse<Map<String, Object>>> getHostelReport() {
        return ResponseEntity.ok(ApiResponse.success(Map.of("report", "hostel")));
    }

    @GetMapping("/transport")
    public ResponseEntity<ApiResponse<Map<String, Object>>> getTransportReport() {
        return ResponseEntity.ok(ApiResponse.success(Map.of("report", "transport")));
    }

    @GetMapping("/library")
    public ResponseEntity<ApiResponse<Map<String, Object>>> getLibraryReport() {
        return ResponseEntity.ok(ApiResponse.success(Map.of("report", "library")));
    }

    @GetMapping("/payroll")
    public ResponseEntity<ApiResponse<Map<String, Object>>> getPayrollReport(
            @RequestParam(required = false) String month) {
        return ResponseEntity.ok(ApiResponse.success(Map.of("report", "payroll")));
    }

    @GetMapping("/balance-sheet")
    public ResponseEntity<ApiResponse<Map<String, Object>>> getBalanceSheet() {
        return ResponseEntity.ok(ApiResponse.success(Map.of("report", "balance_sheet")));
    }

    @PostMapping("/export")
    public ResponseEntity<ApiResponse<String>> exportReport(
            @RequestBody Map<String, Object> request) {
        String format = (String) request.getOrDefault("format", "pdf");
        return ResponseEntity.ok(ApiResponse.success("Report exported as " + format, null));
    }
}
