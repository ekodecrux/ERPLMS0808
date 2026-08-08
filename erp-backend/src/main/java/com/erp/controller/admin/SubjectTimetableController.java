package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.SubjectTimetable;
import com.erp.service.SubjectTimetableService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/subject-timetables", "/api/v1/subject-timetables"})
@RequiredArgsConstructor
@Slf4j
public class SubjectTimetableController {

    private final SubjectTimetableService subjectTimetableService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<SubjectTimetable>>> getAll() {
        List<SubjectTimetable> list = subjectTimetableService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<SubjectTimetable>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<SubjectTimetable> result = subjectTimetableService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<SubjectTimetable>> getById(@PathVariable Long id) {
        return subjectTimetableService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<SubjectTimetable>> create(@RequestBody SubjectTimetable entity) {
        SubjectTimetable created = subjectTimetableService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("SubjectTimetable created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<SubjectTimetable>> update(@PathVariable Long id, @RequestBody SubjectTimetable entity) {
        SubjectTimetable updated = subjectTimetableService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("SubjectTimetable updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        subjectTimetableService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("SubjectTimetable deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(subjectTimetableService.count()));
    }
}
