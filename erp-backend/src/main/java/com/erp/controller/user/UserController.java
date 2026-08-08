package com.erp.controller.user;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Chat;
import com.erp.entity.LeaveRequest;
import com.erp.service.ChatService;
import com.erp.service.LeaveRequestService;
import com.erp.service.StudentService;
import com.erp.service.UserService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.http.ResponseEntity;
import org.springframework.security.core.Authentication;
import org.springframework.web.bind.annotation.*;
import java.util.List;
import java.util.HashMap;
import java.util.Map;

@RestController
@RequestMapping({"/api/v1/admin/user", "/api/v1/user"})
@RequiredArgsConstructor
@Slf4j
public class UserController {

    private final UserService userService;
    private final StudentService studentService;
    private final LeaveRequestService leaveRequestService;
    private final ChatService chatService;

    @GetMapping
    public ResponseEntity<ApiResponse<List<Object>>> getAll() {
        return ResponseEntity.ok(ApiResponse.success((List) userService.getAll()));
    }

    @GetMapping("/dashboard")
    public ResponseEntity<ApiResponse<Map<String, Object>>> getDashboard(Authentication auth) {
        Map<String, Object> data = new HashMap<>();
        data.put("totalStudents", studentService.count());
        data.put("totalUsers", userService.count());
        return ResponseEntity.ok(ApiResponse.success(data));
    }

    @GetMapping("/profile")
    public ResponseEntity<ApiResponse<Object>> getProfile(Authentication auth) {
        return ResponseEntity.ok(ApiResponse.success((Object) auth.getPrincipal()));
    }

    @GetMapping("/chats")
    public ResponseEntity<ApiResponse<List<Chat>>> getChats() {
        return ResponseEntity.ok(ApiResponse.success(chatService.getAll()));
    }

    @PostMapping("/chats/send")
    public ResponseEntity<ApiResponse<Object>> sendMessage(@RequestBody Map<String, Object> request) {
        Chat chat = new Chat();
        chat.setMessage((String) request.get("message"));
        chat.setSchoolId(1L);
        chat.setIsActive("yes");
        Chat saved = chatService.create(chat);
        return ResponseEntity.ok(ApiResponse.success((Object) saved));
    }

    @GetMapping("/leaves")
    public ResponseEntity<ApiResponse<List<LeaveRequest>>> getLeaveRequests() {
        return ResponseEntity.ok(ApiResponse.success(leaveRequestService.getAll()));
    }

    @PostMapping("/leaves")
    public ResponseEntity<ApiResponse<Object>> submitLeaveRequest(@RequestBody LeaveRequest request) {
        request.setSchoolId(1L);
        request.setIsActive("yes");
        LeaveRequest saved = leaveRequestService.create(request);
        return ResponseEntity.ok(ApiResponse.success((Object) saved));
    }
}
