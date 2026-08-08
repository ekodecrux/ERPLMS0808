package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.FileType;
import com.erp.service.FileTypeService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/file-types", "/api/v1/file-types"})
@RequiredArgsConstructor
@Slf4j
public class FileTypeController {

    private final FileTypeService fileTypeService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<FileType>>> getAll() {
        List<FileType> list = fileTypeService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<FileType>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<FileType> result = fileTypeService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<FileType>> getById(@PathVariable Long id) {
        return fileTypeService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<FileType>> create(@RequestBody FileType entity) {
        FileType created = fileTypeService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("FileType created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<FileType>> update(@PathVariable Long id, @RequestBody FileType entity) {
        FileType updated = fileTypeService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("FileType updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        fileTypeService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("FileType deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(fileTypeService.count()));
    }
}
