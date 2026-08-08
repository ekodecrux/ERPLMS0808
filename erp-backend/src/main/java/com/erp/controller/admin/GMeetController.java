package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.GMeet;
import com.erp.service.GMeetService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/gmeet", "/api/v1/gmeet"})
@RequiredArgsConstructor
@Slf4j
public class GMeetController {

    private final GMeetService gMeetService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<GMeet>>> getAll() {
        List<GMeet> list = gMeetService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<GMeet>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<GMeet> result = gMeetService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<GMeet>> getById(@PathVariable Long id) {
        return gMeetService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<GMeet>> create(@RequestBody GMeet entity) {
        GMeet created = gMeetService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("GMeet created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<GMeet>> update(@PathVariable Long id, @RequestBody GMeet entity) {
        GMeet updated = gMeetService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("GMeet updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        gMeetService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("GMeet deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(gMeetService.count()));
    }
}
