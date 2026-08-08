package com.erp.job;

import com.erp.service.StudentService;
import com.erp.service.StudentAttendanceService;
import com.erp.service.StudentFeeService;
import com.erp.service.FeeReminderService;
import com.erp.service.NotificationService;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.scheduling.annotation.Scheduled;
import org.springframework.stereotype.Component;

@Component
@RequiredArgsConstructor
@Slf4j
public class ScheduledJobs {

    private final StudentService studentService;
    private final StudentAttendanceService studentAttendanceService;
    private final FeeReminderService feeReminderService;
    private final NotificationService notificationService;

    // Mark absent students daily at 11:59 PM
    @Scheduled(cron = "0 59 23 * * MON-FRI", zone = "Asia/Kolkata")
    public void markAbsentStudents() {
        log.info("Running daily absent marking job");
        try {
            studentAttendanceService.markAbsentForToday();
        } catch (Exception e) {
            log.error("Error marking absent students: {}", e.getMessage());
        }
    }

    // Send fee reminders weekly
    @Scheduled(cron = "0 0 9 * * MON", zone = "Asia/Kolkata")
    public void sendFeeReminders() {
        log.info("Running weekly fee reminder job");
        try {
            feeReminderService.sendReminders();
        } catch (Exception e) {
            log.error("Error sending fee reminders: {}", e.getMessage());
        }
    }

    // Cleanup old sessions daily
    @Scheduled(cron = "0 0 2 * * *", zone = "Asia/Kolkata")
    public void cleanupExpiredSessions() {
        log.info("Running daily cleanup job");
        try {
            notificationService.cleanupOldNotifications(30);
        } catch (Exception e) {
            log.error("Error cleaning up: {}", e.getMessage());
        }
    }

    // Send birthday notifications daily
    @Scheduled(cron = "0 0 8 * * *", zone = "Asia/Kolkata")
    public void sendBirthdayNotifications() {
        log.info("Running daily birthday notification job");
        try {
            notificationService.sendBirthdayNotifications();
        } catch (Exception e) {
            log.error("Error sending birthday notifications: {}", e.getMessage());
        }
    }
}
