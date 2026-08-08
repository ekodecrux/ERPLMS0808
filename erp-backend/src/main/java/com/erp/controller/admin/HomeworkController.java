package com.erp.controller.admin;
import com.erp.dto.response.ApiResponse;
import com.erp.entity.Homework;
import com.erp.service.HomeworkService;
import lombok.RequiredArgsConstructor;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;
import java.util.List;
@RestController
@RequestMapping({"/api/v1/admin/homework", "/api/v1/homework"})
@RequiredArgsConstructor
public class HomeworkController {
    private final HomeworkService homeworkService;
    @GetMapping
    public ResponseEntity<ApiResponse<List<Homework>>> getAll() {
        return ResponseEntity.ok(ApiResponse.success(homeworkService.getAll()));
    }
    @PostMapping
    public ResponseEntity<ApiResponse<Homework>> create(@RequestBody Homework homework) {
        return ResponseEntity.ok(ApiResponse.success("Homework created", homeworkService.create(homework)));
    }
    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        homeworkService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Homework deleted", null));
    }
}
