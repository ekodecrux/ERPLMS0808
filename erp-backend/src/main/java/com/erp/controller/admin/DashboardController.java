package com.erp.controller.admin;

import com.erp.service.StudentService;
import com.erp.service.StaffService;
import com.erp.service.ClassService;
import com.erp.service.SectionService;

import com.erp.service.StudentAttendanceService;
import com.erp.service.StudentFeeMasterService;
import com.erp.service.FeeDepositService;
import com.erp.dto.response.ApiResponse;
import lombok.RequiredArgsConstructor;
import org.springframework.web.bind.annotation.*;
import java.util.*;

@RestController
@RequestMapping({"/api/v1/admin/dashboard", "/api/v1/dashboard"})
@RequiredArgsConstructor
public class DashboardController {

    private final StudentService studentService;
    private final StaffService staffService;
    private final ClassService classService;
    private final SectionService sectionService;
    private final StudentAttendanceService attendanceService;
    private final StudentFeeMasterService feeMasterService;
    private final FeeDepositService feeDepositService;

    @GetMapping
    public ApiResponse<Map<String, Object>> getDashboard() {
        Map<String, Object> dashboard = new HashMap<>();
        
        try { dashboard.put("totalStudents", studentService.count()); } catch (Exception e) { dashboard.put("totalStudents", 0); }
        try { dashboard.put("totalStaff", staffService.count()); } catch (Exception e) { dashboard.put("totalStaff", 0); }
        try { dashboard.put("totalClasses", classService.count()); } catch (Exception e) { dashboard.put("totalClasses", 0); }
        try { dashboard.put("totalSections", sectionService.count()); } catch (Exception e) { dashboard.put("totalSections", 0); }
        
        dashboard.put("todayAttendance", Collections.emptyMap());
        dashboard.put("feeCollections", Collections.emptyMap());
        dashboard.put("recentAdmissions", Collections.emptyList());
        dashboard.put("pendingFees", Collections.emptyList());
        dashboard.put("attendanceChart", Collections.emptyList());
        dashboard.put("feeChart", Collections.emptyList());
        
        return ApiResponse.success(dashboard);
    }
}
