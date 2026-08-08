package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.IpRestriction;
import com.erp.service.IpRestrictionService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/ip-restrictions", "/api/v1/ip-restrictions"})
@RequiredArgsConstructor
@Slf4j
public class IpRestrictionController {

    private final IpRestrictionService ipRestrictionService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<IpRestriction>>> getAll() {
        List<IpRestriction> list = ipRestrictionService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<IpRestriction>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<IpRestriction> result = ipRestrictionService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<IpRestriction>> getById(@PathVariable Long id) {
        return ipRestrictionService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<IpRestriction>> create(@RequestBody IpRestriction entity) {
        IpRestriction created = ipRestrictionService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("IpRestriction created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<IpRestriction>> update(@PathVariable Long id, @RequestBody IpRestriction entity) {
        IpRestriction updated = ipRestrictionService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("IpRestriction updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        ipRestrictionService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("IpRestriction deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(ipRestrictionService.count()));
    }
}
