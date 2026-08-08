package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.SchoolHouse;
import com.erp.service.SchoolHouseService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/school-houses", "/api/v1/school-houses"})
@RequiredArgsConstructor
@Slf4j
public class SchoolHouseController {

    private final SchoolHouseService schoolHouseService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<SchoolHouse>>> getAll() {
        List<SchoolHouse> list = schoolHouseService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<SchoolHouse>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<SchoolHouse> result = schoolHouseService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<SchoolHouse>> getById(@PathVariable Long id) {
        return schoolHouseService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<SchoolHouse>> create(@RequestBody SchoolHouse entity) {
        SchoolHouse created = schoolHouseService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("SchoolHouse created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<SchoolHouse>> update(@PathVariable Long id, @RequestBody SchoolHouse entity) {
        SchoolHouse updated = schoolHouseService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("SchoolHouse updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        schoolHouseService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("SchoolHouse deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(schoolHouseService.count()));
    }
}
