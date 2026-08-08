package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.VehicleRoute;
import com.erp.service.VehicleRouteService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/vehicle-routes", "/api/v1/vehicle-routes"})
@RequiredArgsConstructor
@Slf4j
public class VehicleRouteController {

    private final VehicleRouteService vehicleRouteService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<VehicleRoute>>> getAll() {
        List<VehicleRoute> list = vehicleRouteService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<VehicleRoute>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<VehicleRoute> result = vehicleRouteService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<VehicleRoute>> getById(@PathVariable Long id) {
        return vehicleRouteService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<VehicleRoute>> create(@RequestBody VehicleRoute entity) {
        VehicleRoute created = vehicleRouteService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("VehicleRoute created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<VehicleRoute>> update(@PathVariable Long id, @RequestBody VehicleRoute entity) {
        VehicleRoute updated = vehicleRouteService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("VehicleRoute updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        vehicleRouteService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("VehicleRoute deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(vehicleRouteService.count()));
    }
}
