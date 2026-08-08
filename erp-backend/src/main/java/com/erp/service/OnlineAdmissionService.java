package com.erp.service;

import com.erp.entity.OnlineAdmission;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.OnlineAdmissionRepository;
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
public class OnlineAdmissionService {

    private final OnlineAdmissionRepository onlineAdmissionRepository;

    @Transactional(readOnly = true)
    public List<OnlineAdmission> getAll() {
        Long schoolId = getSchoolId();
        return onlineAdmissionRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Optional<OnlineAdmission> getById(Long id) {
        Long schoolId = getSchoolId();
        return onlineAdmissionRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    public OnlineAdmission create(OnlineAdmission entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return onlineAdmissionRepository.save(entity);
    }

    @Transactional
    public OnlineAdmission update(Long id, OnlineAdmission entity) {
        OnlineAdmission existing = onlineAdmissionRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("OnlineAdmission", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return onlineAdmissionRepository.save(entity);
    }

    @Transactional
    public void delete(Long id) {
        OnlineAdmission entity = onlineAdmissionRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("OnlineAdmission", "id", id));
        entity.setIsActive("no");
        onlineAdmissionRepository.save(entity);
    }

    @Transactional(readOnly = true)
    public long count() {
        return onlineAdmissionRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
