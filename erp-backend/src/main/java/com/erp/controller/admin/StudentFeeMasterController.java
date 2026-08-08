package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.StudentFeeMaster;
import com.erp.service.StudentFeeMasterService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/student-fee-masters", "/api/v1/student-fee-masters"})
@RequiredArgsConstructor
@Slf4j
public class StudentFeeMasterController {

    private final StudentFeeMasterService studentFeeMasterService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<StudentFeeMaster>>> getAll() {
        List<StudentFeeMaster> list = studentFeeMasterService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<StudentFeeMaster>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<StudentFeeMaster> result = studentFeeMasterService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<StudentFeeMaster>> getById(@PathVariable Long id) {
        return studentFeeMasterService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<StudentFeeMaster>> create(@RequestBody StudentFeeMaster entity) {
        StudentFeeMaster created = studentFeeMasterService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("StudentFeeMaster created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<StudentFeeMaster>> update(@PathVariable Long id, @RequestBody StudentFeeMaster entity) {
        StudentFeeMaster updated = studentFeeMasterService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("StudentFeeMaster updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        studentFeeMasterService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("StudentFeeMaster deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(studentFeeMasterService.count()));
    }
}
