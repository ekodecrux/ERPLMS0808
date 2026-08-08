package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Payroll;
import com.erp.service.PayrollService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/payroll", "/api/v1/payroll"})
@RequiredArgsConstructor
@Slf4j
public class PayrollController {

    private final PayrollService payrollService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Payroll>>> getAll() {
        List<Payroll> list = payrollService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<Payroll>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<Payroll> result = payrollService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Payroll>> getById(@PathVariable Long id) {
        return payrollService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Payroll>> create(@RequestBody Payroll entity) {
        Payroll created = payrollService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("Payroll created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Payroll>> update(@PathVariable Long id, @RequestBody Payroll entity) {
        Payroll updated = payrollService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("Payroll updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        payrollService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Payroll deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(payrollService.count()));
    }
}
