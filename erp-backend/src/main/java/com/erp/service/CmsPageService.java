package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.CmsPage;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.CmsPageRepository;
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
public class CmsPageService {

    private final CmsPageRepository cmsPageRepository;

    @Transactional(readOnly = true)
    public List<CmsPage> getAll() {
        Long schoolId = getSchoolId();
        return cmsPageRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<CmsPage> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return cmsPageRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<CmsPage> getById(Long id) {
        Long schoolId = getSchoolId();
        return cmsPageRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "cmsPage", allEntries = true)
    public CmsPage create(CmsPage entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return cmsPageRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "cmsPage", allEntries = true)
    public CmsPage update(Long id, CmsPage entity) {
        CmsPage existing = cmsPageRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("CmsPage", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return cmsPageRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "cmsPage", allEntries = true)
    public void delete(Long id) {
        CmsPage entity = cmsPageRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("CmsPage", "id", id));
        entity.setIsActive("no");
        cmsPageRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "cmsPage", key = "#schoolId")
    public long count() {
        return cmsPageRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
