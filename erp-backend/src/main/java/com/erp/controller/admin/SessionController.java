package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Session;
import com.erp.service.SessionService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/sessions", "/api/v1/sessions"})
@RequiredArgsConstructor
@Slf4j
public class SessionController {

    private final SessionService sessionService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Session>>> getAll() {
        List<Session> list = sessionService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<Session>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<Session> result = sessionService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Session>> getById(@PathVariable Long id) {
        return sessionService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Session>> create(@RequestBody Session entity) {
        Session created = sessionService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("Session created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Session>> update(@PathVariable Long id, @RequestBody Session entity) {
        Session updated = sessionService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("Session updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        sessionService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Session deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(sessionService.count()));
    }
}
