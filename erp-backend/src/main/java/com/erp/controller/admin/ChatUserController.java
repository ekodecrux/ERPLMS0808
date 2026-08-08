package com.erp.controller.admin;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ChatUser;
import com.erp.service.ChatUserService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

import java.util.List;

@RestController
@RequestMapping({"/api/v1/admin/chatUser", "/api/v1/chatUser"})
@RequiredArgsConstructor
@Slf4j
public class ChatUserController {

    private final ChatUserService chatUserService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<ChatUser>>> getAll() {
        List<ChatUser> list = chatUserService.getAll();
        return ResponseEntity.ok(ApiResponse.success(list));
    }

    @GetMapping("/paginated")
    public ResponseEntity<ApiResponse<Page<ChatUser>>> getAllPaginated(
            @RequestParam(defaultValue = "0") int page,
            @RequestParam(defaultValue = "10") int size,
            @RequestParam(defaultValue = "id") String sortBy,
            @RequestParam(defaultValue = "asc") String direction) {
        Sort sort = direction.equalsIgnoreCase("desc")
                ? Sort.by(sortBy).descending()
                : Sort.by(sortBy).ascending();
        Page<ChatUser> result = chatUserService.getAll(PageRequest.of(page, size, sort));
        return ResponseEntity.ok(ApiResponse.success(result));
    }

    @GetMapping("/{id}")
    public ResponseEntity<ApiResponse<ChatUser>> getById(@PathVariable Long id) {
        return chatUserService.getById(id)
                .map(e -> ResponseEntity.ok(ApiResponse.success(e)))
                .orElse(ResponseEntity.notFound().build());
    }

    @PostMapping
    public ResponseEntity<ApiResponse<ChatUser>> create(@RequestBody ChatUser entity) {
        ChatUser created = chatUserService.create(entity);
        return ResponseEntity.ok(ApiResponse.success("ChatUser created successfully", created));
    }

    @PutMapping("/{id}")
    public ResponseEntity<ApiResponse<ChatUser>> update(@PathVariable Long id, @RequestBody ChatUser entity) {
        ChatUser updated = chatUserService.update(id, entity);
        return ResponseEntity.ok(ApiResponse.success("ChatUser updated successfully", updated));
    }

    @DeleteMapping("/{id}")
    public ResponseEntity<ApiResponse<Void>> delete(@PathVariable Long id) {
        chatUserService.delete(id);
        return ResponseEntity.ok(ApiResponse.success("ChatUser deleted successfully", null));
    }

    @GetMapping("/count")
    public ResponseEntity<ApiResponse<Long>> count() {
        return ResponseEntity.ok(ApiResponse.success(chatUserService.count()));
    }
}
