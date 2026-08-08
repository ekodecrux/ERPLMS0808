package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.GenerateIdCard;
import com.erp.service.GenerateIdCardService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/generate-idcards", "/api/v1/generate-idcards"})
@RequiredArgsConstructor
@Slf4j
public class GenerateIdCardController {

    private final GenerateIdCardService generateIdCardService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<GenerateIdCard>>> getAll() {
        List<GenerateIdCard> list = generateIdCardService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<GenerateIdCard>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<GenerateIdCard> result = generateIdCardService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<GenerateIdCard>> getById(@PathVariable Long id) {
        return generateIdCardService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<GenerateIdCard>> create(@RequestBody GenerateIdCard entity) {
        GenerateIdCard created = generateIdCardService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("GenerateIdCard created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<GenerateIdCard>> update(@PathVariable Long id, @RequestBody GenerateIdCard entity) {
        GenerateIdCard updated = generateIdCardService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("GenerateIdCard updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        generateIdCardService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("GenerateIdCard deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(generateIdCardService.count()));
    }
}
