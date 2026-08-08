package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Conference;
import com.erp.service.ConferenceService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/conferences", "/api/v1/conferences"})
@RequiredArgsConstructor
@Slf4j
public class ConferenceController {

    private final ConferenceService conferenceService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Conference>>> getAll() {
        List<Conference> list = conferenceService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<Conference>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<Conference> result = conferenceService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Conference>> getById(@PathVariable Long id) {
        return conferenceService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Conference>> create(@RequestBody Conference entity) {
        Conference created = conferenceService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("Conference created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Conference>> update(@PathVariable Long id, @RequestBody Conference entity) {
        Conference updated = conferenceService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("Conference updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        conferenceService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Conference deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(conferenceService.count()));
    }
}
