package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Timeline;
import com.erp.service.TimelineService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/timelines", "/api/v1/timelines"})
@RequiredArgsConstructor
@Slf4j
public class TimelineController {

    private final TimelineService timelineService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Timeline>>> getAll() {
        List<Timeline> list = timelineService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<Timeline>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<Timeline> result = timelineService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Timeline>> getById(@PathVariable Long id) {
        return timelineService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Timeline>> create(@RequestBody Timeline entity) {
        Timeline created = timelineService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("Timeline created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Timeline>> update(@PathVariable Long id, @RequestBody Timeline entity) {
        Timeline updated = timelineService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("Timeline updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        timelineService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Timeline deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(timelineService.count()));
    }
}
