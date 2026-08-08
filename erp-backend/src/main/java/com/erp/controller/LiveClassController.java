package com.erp.controller;
import com.erp.entity.LiveClass;
import com.erp.service.LiveClassService;
import com.erp.dto.response.ApiResponse;
import jakarta.servlet.http.HttpServletRequest;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.web.bind.annotation.*;
import java.util.List;
@RestController
@RequestMapping({"/api/v1/live-classes", "/api/v1/admin/live-classes"})
public class LiveClassController {
    @Autowired
    private LiveClassService liveClassService;
    private Long getSchoolId(HttpServletRequest request) {
        String schoolId = request.getHeader("X-School-Id");
        if (schoolId == null) {
            schoolId = request.getHeader("X-Tenant-ID");
        }
        return Long.parseLong(schoolId != null ? schoolId : "1");
    }
    @GetMapping
    public ApiResponse<List<LiveClass>> getAll(HttpServletRequest request) {
        return ApiResponse.success(liveClassService.getAllLiveClasses(getSchoolId(request)));
    }
    @PostMapping
    public ApiResponse<LiveClass> create(@RequestBody LiveClass liveClass, HttpServletRequest request) {
        liveClass.setSchoolId(getSchoolId(request));
        return ApiResponse.success(liveClassService.createLiveClass(liveClass));
    }
    @PutMapping("/{id}")
    public ApiResponse<LiveClass> update(@PathVariable Long id, @RequestBody LiveClass liveClass, HttpServletRequest request) {
        liveClass.setId(id);
        return ApiResponse.success(liveClassService.updateLiveClass(liveClass));
    }
    @DeleteMapping("/{id}")
    public ApiResponse<Void> delete(@PathVariable Long id) {
        liveClassService.deleteLiveClass(id);
        return ApiResponse.success(null);
    }
}
