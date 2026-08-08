package com.erp.controller;

import com.erp.dto.request.RegisterRequest;
import com.erp.dto.response.ApiResponse;
import com.erp.entity.User;
import com.erp.security.JwtTokenProvider;
import com.erp.service.UserService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.http.ResponseEntity;
import org.springframework.security.authentication.AuthenticationManager;
import org.springframework.security.authentication.UsernamePasswordAuthenticationToken;
import org.springframework.security.core.Authentication;
import org.springframework.security.core.context.SecurityContextHolder;
import org.springframework.web.bind.annotation.*;
import java.util.HashMap;
import java.util.Map;
import java.util.Optional;

@RestController
@RequestMapping({"/api/v1/admin/auth", "/api/v1/auth"})
@RequiredArgsConstructor
@Slf4j
public class AuthController {

    private final AuthenticationManager authenticationManager;
    private final JwtTokenProvider tokenProvider;
    private final UserService userService;

    @PostMapping("/login")
    public ResponseEntity<Map<String, Object>> login(@RequestBody Map<String, String> request) {
        Authentication authentication = authenticationManager.authenticate(
                new UsernamePasswordAuthenticationToken(
                        request.get("username"),
                        request.get("password")
                )
        );
        SecurityContextHolder.getContext().setAuthentication(authentication);
        String token = tokenProvider.generateToken(authentication);
        String refreshToken = tokenProvider.generateRefreshToken(request.get("username"));
        
        // Fetch user details
        Optional<User> userOpt = userService.getByUsername(request.get("username"));
        
        Map<String, Object> response = new HashMap<>();
        response.put("success", true);
        response.put("message", "Login successful");
        response.put("token", token);
        response.put("refreshToken", refreshToken);
        response.put("tokenType", "Bearer");
        
        if (userOpt.isPresent()) {
            User user = userOpt.get();
            Map<String, Object> userMap = new HashMap<>();
            userMap.put("id", user.getId());
            userMap.put("username", user.getUsername());
            userMap.put("role", user.getRole() != null ? user.getRole() : "USER");
            userMap.put("schoolId", user.getSchoolId() != null ? user.getSchoolId() : 1L);
            response.put("user", userMap);
            log.info("User found: {} role={}", user.getUsername(), user.getRole());
        } else {
            log.warn("User NOT found for username: {}", request.get("username"));
            // Still return default user info
            Map<String, Object> userMap = new HashMap<>();
            userMap.put("id", 0);
            userMap.put("username", request.get("username"));
            userMap.put("role", "USER");
            userMap.put("schoolId", 1);
            response.put("user", userMap);
        }
        
        return ResponseEntity.ok(response);
    }

    @PostMapping("/register")
    public ResponseEntity<Map<String, Object>> register(@RequestBody RegisterRequest request) {
        User user = new User();
        user.setUsername(request.getUsername());
        user.setPassword(request.getPassword());
        user.setRole(request.getRole() != null ? request.getRole() : "USER");
        user.setUserId(1L);
        user.setSchoolId(request.getSchoolId() != null ? request.getSchoolId() : 1L);
        User created = userService.create(user);
        
        Map<String, Object> response = new HashMap<>();
        response.put("success", true);
        response.put("message", "Registration successful");
        response.put("id", created.getId());
        response.put("username", created.getUsername());
        response.put("role", created.getRole());
        
        return ResponseEntity.ok(response);
    }

    @PostMapping("/refresh")
    public ResponseEntity<Map<String, Object>> refreshToken(@RequestBody Map<String, String> request) {
        String refreshToken = request.get("refreshToken");
        String username = tokenProvider.getUsernameFromToken(refreshToken);
        String newToken = tokenProvider.generateTokenFromUsername(username);
        
        Map<String, Object> response = new HashMap<>();
        response.put("success", true);
        response.put("token", newToken);
        response.put("tokenType", "Bearer");
        
        return ResponseEntity.ok(response);
    }

    @GetMapping("/me")
    public ResponseEntity<Map<String, Object>> getCurrentUser() {
        Authentication auth = SecurityContextHolder.getContext().getAuthentication();
        
        Map<String, Object> response = new HashMap<>();
        response.put("success", true);
        response.put("username", auth.getName());
        
        return ResponseEntity.ok(response);
    }

    @PostMapping("/logout")
    public ResponseEntity<Map<String, Object>> logout() {
        SecurityContextHolder.clearContext();
        
        Map<String, Object> response = new HashMap<>();
        response.put("success", true);
        response.put("message", "Logout successful");
        
        return ResponseEntity.ok(response);
    }
}
