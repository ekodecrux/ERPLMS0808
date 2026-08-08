package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.CmsMedia;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.CmsMediaRepository;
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
public class CmsMediaService {

    private final CmsMediaRepository cmsMediaRepository;

    @Transactional(readOnly = true)
    public List<CmsMedia> getAll() {
        Long schoolId = getSchoolId();
        return cmsMediaRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<CmsMedia> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return cmsMediaRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<CmsMedia> getById(Long id) {
        Long schoolId = getSchoolId();
        return cmsMediaRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "cmsMedia", allEntries = true)
    public CmsMedia create(CmsMedia entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return cmsMediaRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "cmsMedia", allEntries = true)
    public CmsMedia update(Long id, CmsMedia entity) {
        CmsMedia existing = cmsMediaRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("CmsMedia", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return cmsMediaRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "cmsMedia", allEntries = true)
    public void delete(Long id) {
        CmsMedia entity = cmsMediaRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("CmsMedia", "id", id));
        entity.setIsActive("no");
        cmsMediaRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "cmsMedia", key = "#schoolId")
    public long count() {
        return cmsMediaRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
