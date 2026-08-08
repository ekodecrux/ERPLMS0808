package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.GenerateCertificate;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.GenerateCertificateRepository;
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
public class GenerateCertificateService {

    private final GenerateCertificateRepository generateCertificateRepository;

    @Transactional(readOnly = true)
    public List<GenerateCertificate> getAll() {
        Long schoolId = getSchoolId();
        return generateCertificateRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<GenerateCertificate> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return generateCertificateRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<GenerateCertificate> getById(Long id) {
        Long schoolId = getSchoolId();
        return generateCertificateRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "generateCertificate", allEntries = true)
    public GenerateCertificate create(GenerateCertificate entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return generateCertificateRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "generateCertificate", allEntries = true)
    public GenerateCertificate update(Long id, GenerateCertificate entity) {
        GenerateCertificate existing = generateCertificateRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("GenerateCertificate", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return generateCertificateRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "generateCertificate", allEntries = true)
    public void delete(Long id) {
        GenerateCertificate entity = generateCertificateRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("GenerateCertificate", "id", id));
        entity.setIsActive("no");
        generateCertificateRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "generateCertificate", key = "#schoolId")
    public long count() {
        return generateCertificateRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
