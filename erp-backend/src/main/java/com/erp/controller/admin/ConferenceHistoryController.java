package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ConferenceHistory;
import com.erp.service.ConferenceHistoryService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/conference-history", "/api/v1/conference-history"})
@RequiredArgsConstructor
@Slf4j
public class ConferenceHistoryController {

    private final ConferenceHistoryService conferenceHistoryService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<ConferenceHistory>>> getAll() {
        List<ConferenceHistory> list = conferenceHistoryService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<ConferenceHistory>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<ConferenceHistory> result = conferenceHistoryService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<ConferenceHistory>> getById(@PathVariable Long id) {
        return conferenceHistoryService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<ConferenceHistory>> create(@RequestBody ConferenceHistory entity) {
        ConferenceHistory created = conferenceHistoryService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("ConferenceHistory created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<ConferenceHistory>> update(@PathVariable Long id, @RequestBody ConferenceHistory entity) {
        ConferenceHistory updated = conferenceHistoryService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("ConferenceHistory updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        conferenceHistoryService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("ConferenceHistory deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(conferenceHistoryService.count()));
    }
}
