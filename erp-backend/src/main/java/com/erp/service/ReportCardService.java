package com.erp.service;

import com.erp.entity.Student;
import com.erp.repository.StudentRepository;
import com.openhtmltopdf.pdfboxout.PdfRendererBuilder;
import lombok.RequiredArgsConstructor;
import org.springframework.stereotype.Service;

import java.io.ByteArrayOutputStream;
import java.util.Optional;

@Service
@RequiredArgsConstructor
public class ReportCardService {
    private final StudentRepository studentRepository;

    public byte[] generateCbseReportCard(Long studentId) throws Exception {
        Optional<Student> studentOpt = studentRepository.findById(studentId);
        if (studentOpt.isEmpty()) {
            throw new RuntimeException("Student not found");
        }
        Student student = studentOpt.get();

        String html = generateHtml(student);
        
        ByteArrayOutputStream os = new ByteArrayOutputStream();
        PdfRendererBuilder builder = new PdfRendererBuilder();
        builder.useFastMode();
        builder.withHtmlContent(html, "/");
        builder.toStream(os);
        builder.run();
        
        return os.toByteArray();
    }

    private String generateHtml(Student student) {
        return "<html>" +
                "<head>" +
                "<style>" +
                "body { font-family: 'Helvetica', sans-serif; padding: 40px; color: #333; }" +
                ".header { text-align: center; border-bottom: 2px solid #4f46e5; padding-bottom: 20px; margin-bottom: 30px; }" +
                ".school-name { font-size: 28px; font-weight: bold; color: #4f46e5; text-transform: uppercase; }" +
                ".report-title { font-size: 18px; margin-top: 10px; font-weight: bold; }" +
                ".student-info { display: flex; justify-content: space-between; margin-bottom: 30px; }" +
                ".info-group { margin-bottom: 10px; }" +
                ".label { font-weight: bold; color: #666; width: 120px; display: inline-block; }" +
                "table { width: 100%; border-collapse: collapse; margin-top: 20px; }" +
                "th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }" +
                "th { background-color: #f8fafc; color: #4f46e5; font-weight: bold; }" +
                ".footer { margin-top: 50px; display: flex; justify-content: space-between; }" +
                ".signature { border-top: 1px solid #333; width: 200px; text-align: center; padding-top: 10px; font-weight: bold; }" +
                "</style>" +
                "</head>" +
                "<body>" +
                "<div class='header'>" +
                "<div class='school-name'>Vilsa International School</div>" +
                "<div class='report-title'>CBSE ANNUAL PROGRESS REPORT (2025-26)</div>" +
                "</div>" +
                "<div class='student-info'>" +
                "<div class='info-group'><span class='label'>Student Name:</span> " + student.getFirstname() + " " + student.getLastname() + "</div>" +
                "<div class='info-group'><span class='label'>Roll No:</span> " + (student.getRollNo() != null ? student.getRollNo() : "N/A") + "</div>" +
                "<div class='info-group'><span class='label'>Admission No:</span> " + student.getAdmissionNo() + "</div>" +
                "<div class='info-group'><span class='label'>Class:</span> 10th - A</div>" +
                "</div>" +
                "<h3>Scholastic Areas</h3>" +
                "<table>" +
                "<thead>" +
                "<tr>" +
                "<th>Subject</th>" +
                "<th>Periodic Test (10)</th>" +
                "<th>Notebook (5)</th>" +
                "<th>Subject Enrichment (5)</th>" +
                "<th>Annual Exam (80)</th>" +
                "<th>Total (100)</th>" +
                "<th>Grade</th>" +
                "</tr>" +
                "</thead>" +
                "<tbody>" +
                "<tr><td>English</td><td>9</td><td>5</td><td>5</td><td>72</td><td>91</td><td>A1</td></tr>" +
                "<tr><td>Mathematics</td><td>8</td><td>4</td><td>5</td><td>75</td><td>92</td><td>A1</td></tr>" +
                "<tr><td>Science</td><td>9</td><td>5</td><td>4</td><td>70</td><td>88</td><td>A2</td></tr>" +
                "<tr><td>Social Science</td><td>8</td><td>5</td><td>5</td><td>68</td><td>86</td><td>A2</td></tr>" +
                "<tr><td>Hindi</td><td>9</td><td>5</td><td>5</td><td>74</td><td>93</td><td>A1</td></tr>" +
                "</tbody>" +
                "</table>" +
                "<h3>Co-Scholastic Areas</h3>" +
                "<table>" +
                "<thead>" +
                "<tr><th>Activity</th><th>Grade</th></tr>" +
                "</thead>" +
                "<tbody>" +
                "<tr><td>Work Education</td><td>A</td></tr>" +
                "<tr><td>Art Education</td><td>A</td></tr>" +
                "<tr><td>Health & Physical Education</td><td>A</td></tr>" +
                "</tbody>" +
                "</table>" +
                "<div class='footer'>" +
                "<div class='signature'>Class Teacher</div>" +
                "<div class='signature'>Principal</div>" +
                "<div class='signature'>Parent</div>" +
                "</div>" +
                "</body>" +
                "</html>";
    }
}
