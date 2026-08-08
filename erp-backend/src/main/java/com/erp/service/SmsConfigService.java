package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.SmsConfig;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.SmsConfigRepository;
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
public class SmsConfigService {

    private final SmsConfigRepository smsConfigRepository;

    @Transactional(readOnly = true)
    public List<SmsConfig> getAll() {
        Long schoolId = getSchoolId();
        return smsConfigRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<SmsConfig> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return smsConfigRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<SmsConfig> getById(Long id) {
        Long schoolId = getSchoolId();
        return smsConfigRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "smsConfig", allEntries = true)
    public SmsConfig create(SmsConfig entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return smsConfigRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "smsConfig", allEntries = true)
    public SmsConfig update(Long id, SmsConfig entity) {
        SmsConfig existing = smsConfigRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("SmsConfig", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return smsConfigRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "smsConfig", allEntries = true)
    public void delete(Long id) {
        SmsConfig entity = smsConfigRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("SmsConfig", "id", id));
        entity.setIsActive("no");
        smsConfigRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "smsConfig", key = "#schoolId")
    public long count() {
        return smsConfigRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
