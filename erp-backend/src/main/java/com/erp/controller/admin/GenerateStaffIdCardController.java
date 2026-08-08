package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.GenerateStaffIdCard;
import com.erp.service.GenerateStaffIdCardService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/generate-staff-idcards", "/api/v1/generate-staff-idcards"})
@RequiredArgsConstructor
@Slf4j
public class GenerateStaffIdCardController {

    private final GenerateStaffIdCardService generateStaffIdCardService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<GenerateStaffIdCard>>> getAll() {
        List<GenerateStaffIdCard> list = generateStaffIdCardService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<GenerateStaffIdCard>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<GenerateStaffIdCard> result = generateStaffIdCardService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<GenerateStaffIdCard>> getById(@PathVariable Long id) {
        return generateStaffIdCardService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<GenerateStaffIdCard>> create(@RequestBody GenerateStaffIdCard entity) {
        GenerateStaffIdCard created = generateStaffIdCardService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("GenerateStaffIdCard created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<GenerateStaffIdCard>> update(@PathVariable Long id, @RequestBody GenerateStaffIdCard entity) {
        GenerateStaffIdCard updated = generateStaffIdCardService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("GenerateStaffIdCard updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        generateStaffIdCardService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("GenerateStaffIdCard deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(generateStaffIdCardService.count()));
    }
}
