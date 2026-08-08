package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Certificate;
import com.erp.service.CertificateService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping("/api/v1/admin/certificates")
@RequiredArgsConstructor
@Slf4j
public class CertificateController {

    private final CertificateService certificateService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Certificate>>> getAll() {
        List<Certificate> list = certificateService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<Certificate>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<Certificate> result = certificateService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Certificate>> getById(@PathVariable Long id) {
        return certificateService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Certificate>> create(@RequestBody Certificate entity) {
        Certificate created = certificateService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("Certificate created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Certificate>> update(@PathVariable Long id, @RequestBody Certificate entity) {
        Certificate updated = certificateService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("Certificate updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        certificateService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Certificate deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(certificateService.count()));
    }
}
