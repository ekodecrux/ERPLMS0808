package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.GMeetHistory;
import com.erp.service.GMeetHistoryService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/gmeet-history", "/api/v1/gmeet-history"})
@RequiredArgsConstructor
@Slf4j
public class GMeetHistoryController {

    private final GMeetHistoryService gMeetHistoryService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<GMeetHistory>>> getAll() {
        List<GMeetHistory> list = gMeetHistoryService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<GMeetHistory>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<GMeetHistory> result = gMeetHistoryService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<GMeetHistory>> getById(@PathVariable Long id) {
        return gMeetHistoryService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<GMeetHistory>> create(@RequestBody GMeetHistory entity) {
        GMeetHistory created = gMeetHistoryService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("GMeetHistory created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<GMeetHistory>> update(@PathVariable Long id, @RequestBody GMeetHistory entity) {
        GMeetHistory updated = gMeetHistoryService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("GMeetHistory updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        gMeetHistoryService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("GMeetHistory deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(gMeetHistoryService.count()));
    }
}
