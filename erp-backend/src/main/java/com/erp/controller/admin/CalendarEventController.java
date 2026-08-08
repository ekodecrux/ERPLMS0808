package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.CalendarEvent;
import com.erp.service.CalendarEventService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/calendar", "/api/v1/calendar"})
@RequiredArgsConstructor
@Slf4j
public class CalendarEventController {

    private final CalendarEventService calendarEventService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<CalendarEvent>>> getAll() {
        List<CalendarEvent> list = calendarEventService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<CalendarEvent>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<CalendarEvent> result = calendarEventService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<CalendarEvent>> getById(@PathVariable Long id) {
        return calendarEventService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<CalendarEvent>> create(@RequestBody CalendarEvent entity) {
        CalendarEvent created = calendarEventService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("CalendarEvent created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<CalendarEvent>> update(@PathVariable Long id, @RequestBody CalendarEvent entity) {
        CalendarEvent updated = calendarEventService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("CalendarEvent updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        calendarEventService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("CalendarEvent deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(calendarEventService.count()));
    }
}
