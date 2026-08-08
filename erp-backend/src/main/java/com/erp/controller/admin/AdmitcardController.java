package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Admitcard;
import com.erp.service.AdmitcardService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/admitcards", "/api/v1/admitcards"})
@RequiredArgsConstructor
@Slf4j
public class AdmitcardController {

    private final AdmitcardService admitcardService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Admitcard>>> getAll() {
        List<Admitcard> list = admitcardService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<Admitcard>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<Admitcard> result = admitcardService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Admitcard>> getById(@PathVariable Long id) {
        return admitcardService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Admitcard>> create(@RequestBody Admitcard entity) {
        Admitcard created = admitcardService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("Admitcard created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Admitcard>> update(@PathVariable Long id, @RequestBody Admitcard entity) {
        Admitcard updated = admitcardService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("Admitcard updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        admitcardService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Admitcard deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(admitcardService.count()));
    }
}
