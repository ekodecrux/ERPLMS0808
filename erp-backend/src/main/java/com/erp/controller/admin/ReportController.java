package com.erp.controller.admin;

import com.erp.service.ReportCardService;
import lombok.RequiredArgsConstructor;
import org.springframework.http.HttpHeaders;
import org.springframework.http.MediaType;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.*;

@RestController
@RequestMapping({"/api/v1/admin/reports", "/api/v1/reports"})
@RequiredArgsConstructor
public class ReportController {
    private final ReportCardService reportCardService;

    @GetMapping("/cbse/report-card")
    public ResponseEntity<byte[]> generateCbseReportCard(@RequestParam Long studentId) {
        try {
            byte[] data = reportCardService.generateCbseReportCard(studentId);
            return ResponseEntity.ok()
                    .header(HttpHeaders.CONTENT_DISPOSITION, "attachment; filename=cbse_report_card_" + studentId + ".pdf")
                    .contentType(MediaType.APPLICATION_PDF)
                    .body(data);
        } catch (Exception e) {
            return ResponseEntity.internalServerError().build();
        }
    }
}
