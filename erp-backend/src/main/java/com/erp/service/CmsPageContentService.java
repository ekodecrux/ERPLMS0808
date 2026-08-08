package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.CmsPageContent;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.CmsPageContentRepository;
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
public class CmsPageContentService {

    private final CmsPageContentRepository cmsPageContentRepository;

    @Transactional(readOnly = true)
    public List<CmsPageContent> getAll() {
        Long schoolId = getSchoolId();
        return cmsPageContentRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<CmsPageContent> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return cmsPageContentRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<CmsPageContent> getById(Long id) {
        Long schoolId = getSchoolId();
        return cmsPageContentRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "cmsPageContent", allEntries = true)
    public CmsPageContent create(CmsPageContent entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return cmsPageContentRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "cmsPageContent", allEntries = true)
    public CmsPageContent update(Long id, CmsPageContent entity) {
        CmsPageContent existing = cmsPageContentRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("CmsPageContent", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return cmsPageContentRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "cmsPageContent", allEntries = true)
    public void delete(Long id) {
        CmsPageContent entity = cmsPageContentRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("CmsPageContent", "id", id));
        entity.setIsActive("no");
        cmsPageContentRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "cmsPageContent", key = "#schoolId")
    public long count() {
        return cmsPageContentRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
