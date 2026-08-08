package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.EmailConfig;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.EmailConfigRepository;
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
public class EmailConfigService {

    private final EmailConfigRepository emailConfigRepository;

    @Transactional(readOnly = true)
    public List<EmailConfig> getAll() {
        Long schoolId = getSchoolId();
        return emailConfigRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<EmailConfig> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return emailConfigRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<EmailConfig> getById(Long id) {
        Long schoolId = getSchoolId();
        return emailConfigRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "emailConfig", allEntries = true)
    public EmailConfig create(EmailConfig entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return emailConfigRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "emailConfig", allEntries = true)
    public EmailConfig update(Long id, EmailConfig entity) {
        EmailConfig existing = emailConfigRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("EmailConfig", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return emailConfigRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "emailConfig", allEntries = true)
    public void delete(Long id) {
        EmailConfig entity = emailConfigRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("EmailConfig", "id", id));
        entity.setIsActive("no");
        emailConfigRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "emailConfig", key = "#schoolId")
    public long count() {
        return emailConfigRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
