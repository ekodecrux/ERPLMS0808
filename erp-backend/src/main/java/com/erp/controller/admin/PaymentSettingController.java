package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.PaymentSetting;
import com.erp.service.PaymentSettingService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/payment-settings", "/api/v1/payment-settings"})
@RequiredArgsConstructor
@Slf4j
public class PaymentSettingController {

    private final PaymentSettingService paymentSettingService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<PaymentSetting>>> getAll() {
        List<PaymentSetting> list = paymentSettingService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<PaymentSetting>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<PaymentSetting> result = paymentSettingService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<PaymentSetting>> getById(@PathVariable Long id) {
        return paymentSettingService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<PaymentSetting>> create(@RequestBody PaymentSetting entity) {
        PaymentSetting created = paymentSettingService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("PaymentSetting created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<PaymentSetting>> update(@PathVariable Long id, @RequestBody PaymentSetting entity) {
        PaymentSetting updated = paymentSettingService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("PaymentSetting updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        paymentSettingService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("PaymentSetting deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(paymentSettingService.count()));
    }
}
