package com.erp.controller;

import com.erp.dto.response.ApiResponse;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.beans.factory.annotation.Value;
import org.springframework.core.io.Resource;
import org.springframework.core.io.UrlResource;
import org.springframework.http.HttpHeaders;
import org.springframework.http.MediaType;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;
import org.springframework.web.multipart.MultipartFile;

import java.io.IOException;
import java.net.MalformedURLException;
import java.nio.file.*;
import java.util.*;

@RestController
@RequestMapping({"/api/v1/admin/upload", "/api/v1/upload"})
@RequiredArgsConstructor
@Slf4j
public class FileUploadController {

    @Value("${app.upload.base-path}")
    private String uploadPath;

    private final List<String> allowedTypes = List.of(
            "image/jpeg", "image/png", "image/gif", "image/webp", "image/svg+xml",
            "application/pdf", "application/msword",
            "application/vnd.openxmlformats-officedocument.wordprocessingml.document",
            "application/vnd.ms-excel",
            "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
            "text/csv", "video/mp4", "audio/mpeg"
    );

    @PostMapping("/image")
    public ResponseEntity<ApiResponse<Map<String, Object>>> uploadImage(@RequestParam("file") MultipartFile file) {
        return uploadFile(file, "images");
    }

    @PostMapping("/document")
    public ResponseEntity<ApiResponse<Map<String, Object>>> uploadDocument(@RequestParam("file") MultipartFile file) {
        return uploadFile(file, "documents");
    }

    @PostMapping("/bulk")
    public ResponseEntity<ApiResponse<List<Map<String, Object>>>> uploadBulk(@RequestParam("files") MultipartFile[] files) {
        List<Map<String, Object>> results = new ArrayList<>();
        for (MultipartFile file : files) {
            ResponseEntity<ApiResponse<Map<String, Object>>> response = uploadFile(file, "uploads");
            if (response.getBody() != null && response.getBody().getData() != null) {
                results.add(response.getBody().getData());
            }
        }
        return ResponseEntity.ok(ApiResponse.success(results.size() + " files uploaded", results));
    }

    @GetMapping("/download/{filename}")
    public ResponseEntity<Resource> downloadFile(@PathVariable String filename) {
        try {
            Path filePath = Paths.get(uploadPath).resolve(filename).normalize();
            Resource resource = new UrlResource(filePath.toUri());
            return ResponseEntity.ok()
                    .contentType(MediaType.APPLICATION_OCTET_STREAM)
                    .header(HttpHeaders.CONTENT_DISPOSITION, "attachment; filename=\"" + resource.getFilename() + "\"")
                    .body(resource);
        } catch (MalformedURLException e) {
            return ResponseEntity.notFound().build();
        }
    }

    @DeleteMapping("/{filename}")
    public ResponseEntity<ApiResponse<String>> deleteFile(@PathVariable String filename) {
        try {
            Path filePath = Paths.get(uploadPath).resolve(filename);
            Files.deleteIfExists(filePath);
            return ResponseEntity.ok(ApiResponse.success("File deleted successfully", null));
        } catch (IOException e) {
            return ResponseEntity.internalServerError()
                    .body(ApiResponse.error("Failed to delete file"));
        }
    }

    private ResponseEntity<ApiResponse<Map<String, Object>>> uploadFile(MultipartFile file, String subfolder) {
        if (!allowedTypes.contains(file.getContentType())) {
            return ResponseEntity.badRequest()
                    .body(ApiResponse.error("File type not allowed: " + file.getContentType()));
        }
        try {
            String originalFilename = file.getOriginalFilename();
            String extension = originalFilename != null
                    ? originalFilename.substring(originalFilename.lastIndexOf('.'))
                    : "";
            String newFilename = UUID.randomUUID().toString() + extension;

            Path targetPath = Paths.get(uploadPath, subfolder);
            Files.createDirectories(targetPath);
            Path destination = targetPath.resolve(newFilename);
            Files.copy(file.getInputStream(), destination, StandardCopyOption.REPLACE_EXISTING);

            Map<String, Object> result = Map.of(
                    "filename", newFilename,
                    "originalName", originalFilename,
                    "size", file.getSize(),
                    "type", file.getContentType(),
                    "url", "/api/v1/upload/download/" + newFilename
            );
            return ResponseEntity.ok(ApiResponse.success("File uploaded successfully", result));
        } catch (IOException e) {
            return ResponseEntity.internalServerError()
                    .body(ApiResponse.error("Failed to upload file: " + e.getMessage()));
        }
    }
}
