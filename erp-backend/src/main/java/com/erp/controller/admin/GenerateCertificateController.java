package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.GenerateCertificate;
import com.erp.service.GenerateCertificateService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/generate-certificates", "/api/v1/generate-certificates"})
@RequiredArgsConstructor
@Slf4j
public class GenerateCertificateController {

    private final GenerateCertificateService generateCertificateService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<GenerateCertificate>>> getAll() {
        List<GenerateCertificate> list = generateCertificateService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<GenerateCertificate>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<GenerateCertificate> result = generateCertificateService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<GenerateCertificate>> getById(@PathVariable Long id) {
        return generateCertificateService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<GenerateCertificate>> create(@RequestBody GenerateCertificate entity) {
        GenerateCertificate created = generateCertificateService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("GenerateCertificate created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<GenerateCertificate>> update(@PathVariable Long id, @RequestBody GenerateCertificate entity) {
        GenerateCertificate updated = generateCertificateService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("GenerateCertificate updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        generateCertificateService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("GenerateCertificate deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(generateCertificateService.count()));
    }
}
