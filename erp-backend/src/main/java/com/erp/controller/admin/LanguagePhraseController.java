package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.LanguagePhrase;
import com.erp.service.LanguagePhraseService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/language-phrases", "/api/v1/language-phrases"})
@RequiredArgsConstructor
@Slf4j
public class LanguagePhraseController {

    private final LanguagePhraseService languagePhraseService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<LanguagePhrase>>> getAll() {
        List<LanguagePhrase> list = languagePhraseService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<LanguagePhrase>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<LanguagePhrase> result = languagePhraseService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<LanguagePhrase>> getById(@PathVariable Long id) {
        return languagePhraseService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<LanguagePhrase>> create(@RequestBody LanguagePhrase entity) {
        LanguagePhrase created = languagePhraseService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("LanguagePhrase created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<LanguagePhrase>> update(@PathVariable Long id, @RequestBody LanguagePhrase entity) {
        LanguagePhrase updated = languagePhraseService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("LanguagePhrase updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        languagePhraseService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("LanguagePhrase deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(languagePhraseService.count()));
    }
}
