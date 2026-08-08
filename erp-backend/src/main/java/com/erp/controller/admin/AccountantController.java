package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Accountant;
import com.erp.service.AccountantService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/accountants", "/api/v1/accountants"})
@RequiredArgsConstructor
@Slf4j
public class AccountantController {

    private final AccountantService accountantService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Accountant>>> getAll() {
        List<Accountant> list = accountantService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<Accountant>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<Accountant> result = accountantService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Accountant>> getById(@PathVariable Long id) {
        return accountantService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Accountant>> create(@RequestBody Accountant entity) {
        Accountant created = accountantService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("Accountant created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Accountant>> update(@PathVariable Long id, @RequestBody Accountant entity) {
        Accountant updated = accountantService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("Accountant updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        accountantService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Accountant deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(accountantService.count()));
    }
}
