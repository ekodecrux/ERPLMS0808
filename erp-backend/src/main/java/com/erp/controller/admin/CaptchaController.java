package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Captcha;
import com.erp.service.CaptchaService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/captcha", "/api/v1/captcha"})
@RequiredArgsConstructor
@Slf4j
public class CaptchaController {

    private final CaptchaService captchaService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Captcha>>> getAll() {
        List<Captcha> list = captchaService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<Captcha>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<Captcha> result = captchaService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Captcha>> getById(@PathVariable Long id) {
        return captchaService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Captcha>> create(@RequestBody Captcha entity) {
        Captcha created = captchaService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("Captcha created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Captcha>> update(@PathVariable Long id, @RequestBody Captcha entity) {
        Captcha updated = captchaService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("Captcha updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        captchaService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Captcha deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(captchaService.count()));
    }
}
