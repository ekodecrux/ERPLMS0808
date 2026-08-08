package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.HostelRoom;
import com.erp.service.HostelRoomService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/hostel-rooms", "/api/v1/hostel-rooms"})
@RequiredArgsConstructor
@Slf4j
public class HostelRoomController {

    private final HostelRoomService hostelRoomService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<HostelRoom>>> getAll() {
        List<HostelRoom> list = hostelRoomService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<HostelRoom>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<HostelRoom> result = hostelRoomService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<HostelRoom>> getById(@PathVariable Long id) {
        return hostelRoomService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<HostelRoom>> create(@RequestBody HostelRoom entity) {
        HostelRoom created = hostelRoomService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("HostelRoom created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<HostelRoom>> update(@PathVariable Long id, @RequestBody HostelRoom entity) {
        HostelRoom updated = hostelRoomService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("HostelRoom updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        hostelRoomService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("HostelRoom deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(hostelRoomService.count()));
    }
}
