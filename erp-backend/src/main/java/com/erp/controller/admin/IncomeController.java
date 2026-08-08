package com.erp.controller.admin;
import com.erp.dto.response.ApiResponse;
import com.erp.entity.Income;
import com.erp.service.IncomeService;
import lombok.RequiredArgsConstructor;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;
import java.util.List;
@RestController
@RequestMapping({"/api/v1/admin/income", "/api/v1/income"})
@RequiredArgsConstructor
public class IncomeController {
    private final IncomeService incomeService;
    @GetMapping
    public ResponseEntity<ApiResponse<List<Income>>> getAll() {
        return ResponseEntity.ok(ApiResponse.success(incomeService.getAll()));
    }
    @PostMapping
    public ResponseEntity<ApiResponse<Income>> create(@RequestBody Income income) {
        return ResponseEntity.ok(ApiResponse.success("Income recorded", incomeService.create(income)));
    }
    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        incomeService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Income record deleted", null));
    }
}
