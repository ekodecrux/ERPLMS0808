package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.StudentTransportFee;
import com.erp.service.StudentTransportFeeService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/student-transport-fees", "/api/v1/student-transport-fees"})
@RequiredArgsConstructor
@Slf4j
public class StudentTransportFeeController {

    private final StudentTransportFeeService studentTransportFeeService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<StudentTransportFee>>> getAll() {
        List<StudentTransportFee> list = studentTransportFeeService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<StudentTransportFee>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<StudentTransportFee> result = studentTransportFeeService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<StudentTransportFee>> getById(@PathVariable Long id) {
        return studentTransportFeeService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<StudentTransportFee>> create(@RequestBody StudentTransportFee entity) {
        StudentTransportFee created = studentTransportFeeService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("StudentTransportFee created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<StudentTransportFee>> update(@PathVariable Long id, @RequestBody StudentTransportFee entity) {
        StudentTransportFee updated = studentTransportFeeService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("StudentTransportFee updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        studentTransportFeeService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("StudentTransportFee deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(studentTransportFeeService.count()));
    }
}
