package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Audit;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.AuditRepository;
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
public class AuditService {

    private final AuditRepository auditRepository;

    @Transactional(readOnly = true)
    public List<Audit> getAll() {
        Long schoolId = getSchoolId();
        return auditRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Audit> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return auditRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Audit> getById(Long id) {
        Long schoolId = getSchoolId();
        return auditRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "audit", allEntries = true)
    public Audit create(Audit entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return auditRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "audit", allEntries = true)
    public Audit update(Long id, Audit entity) {
        Audit existing = auditRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Audit", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return auditRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "audit", allEntries = true)
    public void delete(Long id) {
        Audit entity = auditRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Audit", "id", id));
        entity.setIsActive("no");
        auditRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "audit", key = "#schoolId")
    public long count() {
        return auditRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
