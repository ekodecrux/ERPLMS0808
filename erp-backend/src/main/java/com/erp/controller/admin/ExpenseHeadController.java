package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ExpenseHead;
import com.erp.service.ExpenseHeadService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/expense-heads", "/api/v1/expense-heads"})
@RequiredArgsConstructor
@Slf4j
public class ExpenseHeadController {

    private final ExpenseHeadService expenseHeadService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<ExpenseHead>>> getAll() {
        List<ExpenseHead> list = expenseHeadService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<ExpenseHead>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<ExpenseHead> result = expenseHeadService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<ExpenseHead>> getById(@PathVariable Long id) {
        return expenseHeadService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<ExpenseHead>> create(@RequestBody ExpenseHead entity) {
        ExpenseHead created = expenseHeadService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("ExpenseHead created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<ExpenseHead>> update(@PathVariable Long id, @RequestBody ExpenseHead entity) {
        ExpenseHead updated = expenseHeadService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("ExpenseHead updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        expenseHeadService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("ExpenseHead deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(expenseHeadService.count()));
    }
}
