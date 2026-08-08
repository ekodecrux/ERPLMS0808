package com.erp.service;

import com.erp.entity.Notification;
import com.erp.entity.Student;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.NotificationRepository;
import com.erp.tenant.TenantContext;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;
import java.time.LocalDate;
import java.time.LocalDateTime;
import java.util.List;
import java.util.Optional;

@Service
@RequiredArgsConstructor
@Slf4j
public class NotificationService {

    private final NotificationRepository notificationRepository;
    private final StudentService studentService;

    @Transactional(readOnly = true)
    public List<Notification> getAll() {
        Long schoolId = getSchoolId();
        return notificationRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Optional<Notification> getById(Long id) {
        Long schoolId = getSchoolId();
        return notificationRepository.findById(id).filter(n -> n.getSchoolId().equals(schoolId));
    }

    @Transactional
    public Notification create(Notification entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return notificationRepository.save(entity);
    }

    @Transactional
    public void delete(Long id) {
        Notification entity = notificationRepository.findById(id)
                .filter(n -> n.getSchoolId().equals(getSchoolId()))
                .orElseThrow(() -> new ResourceNotFoundException("Notification", "id", id));
        entity.setIsActive("no");
        notificationRepository.save(entity);
    }

    @Transactional
    public void cleanupOldNotifications(int daysOld) {
        LocalDateTime cutoff = LocalDateTime.now().minusDays(daysOld);
        List<Notification> old = notificationRepository.findByCreatedAtBefore(cutoff);
        notificationRepository.deleteAll(old);
    }

    @Transactional
    public void sendBirthdayNotifications() {
        LocalDate today = LocalDate.now();
        List<Student> students = studentService.getAll();
        for (Student student : students) {
            if (student.getDob() != null && student.getDob().getMonthValue() == today.getMonthValue() && student.getDob().getDayOfMonth() == today.getDayOfMonth()) {
                Notification notification = new Notification();
                notification.setTitle("Happy Birthday!");
                notification.setMessage("Happy Birthday to " + student.getFirstname());
                notification.setSchoolId(getSchoolId());
                notification.setIsActive("yes");
                notificationRepository.save(notification);
            }
        }
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
