package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ExamSchedule;
import com.erp.service.ExamScheduleService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/exam-schedules", "/api/v1/exam-schedules"})
@RequiredArgsConstructor
@Slf4j
public class ExamScheduleController {

    private final ExamScheduleService examScheduleService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<ExamSchedule>>> getAll() {
        List<ExamSchedule> list = examScheduleService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<ExamSchedule>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<ExamSchedule> result = examScheduleService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<ExamSchedule>> getById(@PathVariable Long id) {
        return examScheduleService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<ExamSchedule>> create(@RequestBody ExamSchedule entity) {
        ExamSchedule created = examScheduleService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("ExamSchedule created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<ExamSchedule>> update(@PathVariable Long id, @RequestBody ExamSchedule entity) {
        ExamSchedule updated = examScheduleService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("ExamSchedule updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        examScheduleService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("ExamSchedule deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(examScheduleService.count()));
    }
}
