package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.CmsMenuItem;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.CmsMenuItemRepository;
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
public class CmsMenuItemService {

    private final CmsMenuItemRepository cmsMenuItemRepository;

    @Transactional(readOnly = true)
    public List<CmsMenuItem> getAll() {
        Long schoolId = getSchoolId();
        return cmsMenuItemRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<CmsMenuItem> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return cmsMenuItemRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<CmsMenuItem> getById(Long id) {
        Long schoolId = getSchoolId();
        return cmsMenuItemRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "cmsMenuItem", allEntries = true)
    public CmsMenuItem create(CmsMenuItem entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return cmsMenuItemRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "cmsMenuItem", allEntries = true)
    public CmsMenuItem update(Long id, CmsMenuItem entity) {
        CmsMenuItem existing = cmsMenuItemRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("CmsMenuItem", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return cmsMenuItemRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "cmsMenuItem", allEntries = true)
    public void delete(Long id) {
        CmsMenuItem entity = cmsMenuItemRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("CmsMenuItem", "id", id));
        entity.setIsActive("no");
        cmsMenuItemRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "cmsMenuItem", key = "#schoolId")
    public long count() {
        return cmsMenuItemRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
