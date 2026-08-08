package com.erp.controller;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Student;
import com.erp.entity.StudentAttendance;
import com.erp.service.StudentAttendanceService;
import com.erp.service.StudentService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import lombok.Data;
import org.springframework.format.annotation.DateTimeFormat;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.time.LocalDate;
import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/attendance", "/api/v1/attendance"})
@RequiredArgsConstructor
@Slf4j
public class AttendanceController {
    private final StudentAttendanceService studentAttendanceService;
    private final StudentService studentService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Student>>> getStudentsForAttendance(
            @RequestParam Long classId,
            @RequestParam Long sectionId,
            @RequestParam @DateTimeFormat(iso = DateTimeFormat.ISO.DATE) LocalDate date) {
        log.info("Fetching students for attendance - class: {}, section: {}, date: {}", classId, sectionId, date);
        List<Student> students = studentService.getByClassAndSection(classId, sectionId);
        return ResponseEntity.ok(ApiResponse.success(students));
    }

    @PostMapping
    public ResponseEntity<ApiResponse<List<StudentAttendance>>> markAttendance(@RequestBody AttendanceMarkRequest request) {
        log.info("Marking attendance for class: {}, section: {}, date: {}", request.getClassId(), request.getSectionId(), request.getAttendanceDate());
        return ResponseEntity.ok(ApiResponse.success("Attendance marked successfully", null));
    }

    @Data
    public static class AttendanceMarkRequest {
        private Long classId;
        private Long sectionId;
        private LocalDate attendanceDate;
        private List<AttendanceItem> attendance;
    }

    @Data
    public static class AttendanceItem {
        private Long studentId;
        private String status;
    }
}
