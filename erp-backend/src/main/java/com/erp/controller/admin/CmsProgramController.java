package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.CmsProgram;
import com.erp.service.CmsProgramService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/cms-programs", "/api/v1/cms-programs"})
@RequiredArgsConstructor
@Slf4j
public class CmsProgramController {

    private final CmsProgramService cmsProgramService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<CmsProgram>>> getAll() {
        List<CmsProgram> list = cmsProgramService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<CmsProgram>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<CmsProgram> result = cmsProgramService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<CmsProgram>> getById(@PathVariable Long id) {
        return cmsProgramService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<CmsProgram>> create(@RequestBody CmsProgram entity) {
        CmsProgram created = cmsProgramService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("CmsProgram created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<CmsProgram>> update(@PathVariable Long id, @RequestBody CmsProgram entity) {
        CmsProgram updated = cmsProgramService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("CmsProgram updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        cmsProgramService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("CmsProgram deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(cmsProgramService.count()));
    }
}
