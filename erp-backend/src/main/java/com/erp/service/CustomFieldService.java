package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.CustomField;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.CustomFieldRepository;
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
public class CustomFieldService {

    private final CustomFieldRepository customFieldRepository;

    @Transactional(readOnly = true)
    public List<CustomField> getAll() {
        Long schoolId = getSchoolId();
        return customFieldRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<CustomField> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return customFieldRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<CustomField> getById(Long id) {
        Long schoolId = getSchoolId();
        return customFieldRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "customField", allEntries = true)
    public CustomField create(CustomField entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return customFieldRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "customField", allEntries = true)
    public CustomField update(Long id, CustomField entity) {
        CustomField existing = customFieldRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("CustomField", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return customFieldRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "customField", allEntries = true)
    public void delete(Long id) {
        CustomField entity = customFieldRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("CustomField", "id", id));
        entity.setIsActive("no");
        customFieldRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "customField", key = "#schoolId")
    public long count() {
        return customFieldRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
