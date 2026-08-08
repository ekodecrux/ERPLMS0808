package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.PickupPoint;
import com.erp.service.PickupPointService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/pickup-points", "/api/v1/pickup-points"})
@RequiredArgsConstructor
@Slf4j
public class PickupPointController {

    private final PickupPointService pickupPointService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<PickupPoint>>> getAll() {
        List<PickupPoint> list = pickupPointService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<PickupPoint>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<PickupPoint> result = pickupPointService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<PickupPoint>> getById(@PathVariable Long id) {
        return pickupPointService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<PickupPoint>> create(@RequestBody PickupPoint entity) {
        PickupPoint created = pickupPointService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("PickupPoint created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<PickupPoint>> update(@PathVariable Long id, @RequestBody PickupPoint entity) {
        PickupPoint updated = pickupPointService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("PickupPoint updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        pickupPointService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("PickupPoint deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(pickupPointService.count()));
    }
}
