package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Chat;
import com.erp.service.ChatService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/chats", "/api/v1/chats"})
@RequiredArgsConstructor
@Slf4j
public class ChatController {

    private final ChatService chatService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Chat>>> getAll() {
        List<Chat> list = chatService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<Chat>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<Chat> result = chatService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<Chat>> getById(@PathVariable Long id) {
        return chatService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<Chat>> create(@RequestBody Chat entity) {
        Chat created = chatService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("Chat created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<Chat>> update(@PathVariable Long id, @RequestBody Chat entity) {
        Chat updated = chatService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("Chat updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        chatService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("Chat deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(chatService.count()));
    }
}
