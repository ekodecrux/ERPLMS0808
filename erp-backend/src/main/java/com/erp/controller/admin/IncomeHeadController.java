package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.IncomeHead;
import com.erp.service.IncomeHeadService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/income-heads", "/api/v1/income-heads"})
@RequiredArgsConstructor
@Slf4j
public class IncomeHeadController {

    private final IncomeHeadService incomeHeadService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<IncomeHead>>> getAll() {
        List<IncomeHead> list = incomeHeadService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<IncomeHead>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<IncomeHead> result = incomeHeadService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<IncomeHead>> getById(@PathVariable Long id) {
        return incomeHeadService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<IncomeHead>> create(@RequestBody IncomeHead entity) {
        IncomeHead created = incomeHeadService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("IncomeHead created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<IncomeHead>> update(@PathVariable Long id, @RequestBody IncomeHead entity) {
        IncomeHead updated = incomeHeadService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("IncomeHead updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        incomeHeadService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("IncomeHead deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(incomeHeadService.count()));
    }
}
