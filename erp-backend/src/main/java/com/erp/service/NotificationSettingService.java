package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.NotificationSetting;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.NotificationSettingRepository;
import com.erp.tenant.TenantContext;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.cache.annotation.CacheEvict;
import org.springframework.cache.annotation.Cacheable;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Pageable;
import org.springframework.data.domain.Sort;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;

import java.util.List;
import java.util.Optional;

@Service
@RequiredArgsConstructor
@Slf4j
public class NotificationSettingService {

    private final NotificationSettingRepository notificationSettingRepository;

    @Transactional(readOnly = true)
    public List<NotificationSetting> getAll() {
        Long schoolId = getSchoolId();
        return notificationSettingRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<NotificationSetting> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return notificationSettingRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<NotificationSetting> getById(Long id) {
        Long schoolId = getSchoolId();
        return notificationSettingRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "notificationSetting", allEntries = true)
    public NotificationSetting create(NotificationSetting entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return notificationSettingRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "notificationSetting", allEntries = true)
    public NotificationSetting update(Long id, NotificationSetting entity) {
        NotificationSetting existing = notificationSettingRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("NotificationSetting", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return notificationSettingRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "notificationSetting", allEntries = true)
    public void delete(Long id) {
        NotificationSetting entity = notificationSettingRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("NotificationSetting", "id", id));
        entity.setIsActive("no");
        notificationSettingRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "notificationSetting", key = "#schoolId")
    public long count() {
        return notificationSettingRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
