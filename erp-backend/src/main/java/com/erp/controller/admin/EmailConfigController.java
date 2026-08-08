package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.EmailConfig;
import com.erp.service.EmailConfigService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/email-config", "/api/v1/email-config"})
@RequiredArgsConstructor
@Slf4j
public class EmailConfigController {

    private final EmailConfigService emailConfigService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<EmailConfig>>> getAll() {
        List<EmailConfig> list = emailConfigService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<EmailConfig>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<EmailConfig> result = emailConfigService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<EmailConfig>> getById(@PathVariable Long id) {
        return emailConfigService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<EmailConfig>> create(@RequestBody EmailConfig entity) {
        EmailConfig created = emailConfigService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("EmailConfig created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<EmailConfig>> update(@PathVariable Long id, @RequestBody EmailConfig entity) {
        EmailConfig updated = emailConfigService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("EmailConfig updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        emailConfigService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("EmailConfig deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(emailConfigService.count()));
    }
}
