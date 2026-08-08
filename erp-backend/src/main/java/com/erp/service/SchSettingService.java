package com.erp.service;

import com.erp.entity.SchSetting;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.SchSettingRepository;
import com.erp.tenant.TenantContext;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;
import java.util.List;
import java.util.Optional;

@Service
@RequiredArgsConstructor
@Slf4j
public class SchSettingService {

    private final SchSettingRepository schSettingRepository;

    @Transactional(readOnly = true)
    public List<SchSetting> getAll() {
        return schSettingRepository.findBySchoolId(getSchoolId());
    }

    @Transactional(readOnly = true)
    public Optional<SchSetting> getById(Long id) {
        Long schoolId = getSchoolId();
        return schSettingRepository.findById(id).filter(s -> s.getSchoolId().equals(schoolId));
    }

    @Transactional
    public SchSetting create(SchSetting entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return schSettingRepository.save(entity);
    }

    @Transactional
    public SchSetting update(Long id, SchSetting entity) {
        Long schoolId = getSchoolId();
        SchSetting existing = schSettingRepository.findById(id)
                .filter(s -> s.getSchoolId().equals(schoolId))
                .orElseThrow(() -> new ResourceNotFoundException("SchSetting", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return schSettingRepository.save(entity);
    }

    @Transactional
    public void delete(Long id) {
        Long schoolId = getSchoolId();
        SchSetting entity = schSettingRepository.findById(id)
                .filter(s -> s.getSchoolId().equals(schoolId))
                .orElseThrow(() -> new ResourceNotFoundException("SchSetting", "id", id));
        entity.setIsActive("no");
        schSettingRepository.save(entity);
    }

    @Transactional(readOnly = true)
    public List<SchSetting> getSettings() {
        return schSettingRepository.findBySchoolId(getSchoolId());
    }

    @Transactional(readOnly = true)
    public Optional<SchSetting> getByKey(String key) {
        return schSettingRepository.findBySettingKey(key);
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
