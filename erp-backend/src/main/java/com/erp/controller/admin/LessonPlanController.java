package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.LessonPlan;
import com.erp.service.LessonPlanService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/lesson-plans", "/api/v1/lesson-plans"})
@RequiredArgsConstructor
@Slf4j
public class LessonPlanController {

    private final LessonPlanService lessonPlanService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<LessonPlan>>> getAll() {
        List<LessonPlan> list = lessonPlanService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<LessonPlan>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<LessonPlan> result = lessonPlanService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<LessonPlan>> getById(@PathVariable Long id) {
        return lessonPlanService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<LessonPlan>> create(@RequestBody LessonPlan entity) {
        LessonPlan created = lessonPlanService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("LessonPlan created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<LessonPlan>> update(@PathVariable Long id, @RequestBody LessonPlan entity) {
        LessonPlan updated = lessonPlanService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("LessonPlan updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        lessonPlanService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("LessonPlan deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(lessonPlanService.count()));
    }
}
