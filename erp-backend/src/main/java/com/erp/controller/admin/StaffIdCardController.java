package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.StaffIdCard;
import com.erp.service.StaffIdCardService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/staff-idcards", "/api/v1/staff-idcards"})
@RequiredArgsConstructor
@Slf4j
public class StaffIdCardController {

    private final StaffIdCardService staffIdCardService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<StaffIdCard>>> getAll() {
        List<StaffIdCard> list = staffIdCardService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<StaffIdCard>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<StaffIdCard> result = staffIdCardService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<StaffIdCard>> getById(@PathVariable Long id) {
        return staffIdCardService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<StaffIdCard>> create(@RequestBody StaffIdCard entity) {
        StaffIdCard created = staffIdCardService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("StaffIdCard created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<StaffIdCard>> update(@PathVariable Long id, @RequestBody StaffIdCard entity) {
        StaffIdCard updated = staffIdCardService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("StaffIdCard updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        staffIdCardService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("StaffIdCard deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(staffIdCardService.count()));
    }
}
