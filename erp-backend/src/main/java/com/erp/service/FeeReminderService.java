package com.erp.service;

import com.erp.entity.FeeReminder;
import com.erp.entity.Notification;
import com.erp.entity.StudentFee;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.FeeReminderRepository;
import com.erp.repository.NotificationRepository;
import com.erp.repository.StudentFeeRepository;
import com.erp.tenant.TenantContext;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;
import java.time.LocalDateTime;
import java.util.List;
import java.util.Optional;

@Service
@RequiredArgsConstructor
@Slf4j
public class FeeReminderService {

    private final FeeReminderRepository feeReminderRepository;
    private final NotificationRepository notificationRepository;
    private final StudentFeeRepository studentFeeRepository;

    @Transactional(readOnly = true)
    public List<FeeReminder> getAll() {
        Long schoolId = getSchoolId();
        return feeReminderRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Optional<FeeReminder> getById(Long id) {
        Long schoolId = getSchoolId();
        return feeReminderRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    public FeeReminder create(FeeReminder entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return feeReminderRepository.save(entity);
    }

    @Transactional
    public FeeReminder update(Long id, FeeReminder entity) {
        FeeReminder existing = feeReminderRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("FeeReminder", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return feeReminderRepository.save(entity);
    }

    @Transactional
    public void delete(Long id) {
        FeeReminder entity = feeReminderRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("FeeReminder", "id", id));
        entity.setIsActive("no");
        feeReminderRepository.save(entity);
    }

    @Transactional
    public void sendReminders() {
        log.info("Sending fee reminders");
        List<FeeReminder> reminders = feeReminderRepository.findAll();
        for (FeeReminder reminder : reminders) {
            if (reminder.getSentAt() == null) {
                Notification notification = new Notification();
                notification.setTitle("Fee Reminder");
                notification.setMessage("Your fee payment is due. Please pay at the earliest.");
                notification.setSchoolId(getSchoolId());
                notification.setIsActive("yes");
                notificationRepository.save(notification);
                
                reminder.setSentAt(LocalDateTime.now());
                feeReminderRepository.save(reminder);
            }
        }
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
