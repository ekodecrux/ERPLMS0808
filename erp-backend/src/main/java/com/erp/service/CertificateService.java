package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Certificate;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.CertificateRepository;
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
public class CertificateService {

    private final CertificateRepository certificateRepository;

    @Transactional(readOnly = true)
    public List<Certificate> getAll() {
        Long schoolId = getSchoolId();
        return certificateRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Certificate> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return certificateRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Certificate> getById(Long id) {
        Long schoolId = getSchoolId();
        return certificateRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "certificate", allEntries = true)
    public Certificate create(Certificate entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return certificateRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "certificate", allEntries = true)
    public Certificate update(Long id, Certificate entity) {
        Certificate existing = certificateRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Certificate", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return certificateRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "certificate", allEntries = true)
    public void delete(Long id) {
        Certificate entity = certificateRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Certificate", "id", id));
        entity.setIsActive("no");
        certificateRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "certificate", key = "#schoolId")
    public long count() {
        return certificateRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
