package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.StudentIdCard;
import com.erp.service.StudentIdCardService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/student-idcards", "/api/v1/student-idcards"})
@RequiredArgsConstructor
@Slf4j
public class StudentIdCardController {

    private final StudentIdCardService studentIdCardService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<StudentIdCard>>> getAll() {
        List<StudentIdCard> list = studentIdCardService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<StudentIdCard>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<StudentIdCard> result = studentIdCardService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<StudentIdCard>> getById(@PathVariable Long id) {
        return studentIdCardService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<StudentIdCard>> create(@RequestBody StudentIdCard entity) {
        StudentIdCard created = studentIdCardService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("StudentIdCard created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<StudentIdCard>> update(@PathVariable Long id, @RequestBody StudentIdCard entity) {
        StudentIdCard updated = studentIdCardService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("StudentIdCard updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        studentIdCardService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("StudentIdCard deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(studentIdCardService.count()));
    }
}
