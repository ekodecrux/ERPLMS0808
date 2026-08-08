package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.CmsMenu;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.CmsMenuRepository;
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
public class CmsMenuService {

    private final CmsMenuRepository cmsMenuRepository;

    @Transactional(readOnly = true)
    public List<CmsMenu> getAll() {
        Long schoolId = getSchoolId();
        return cmsMenuRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<CmsMenu> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return cmsMenuRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<CmsMenu> getById(Long id) {
        Long schoolId = getSchoolId();
        return cmsMenuRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "cmsMenu", allEntries = true)
    public CmsMenu create(CmsMenu entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return cmsMenuRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "cmsMenu", allEntries = true)
    public CmsMenu update(Long id, CmsMenu entity) {
        CmsMenu existing = cmsMenuRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("CmsMenu", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return cmsMenuRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "cmsMenu", allEntries = true)
    public void delete(Long id) {
        CmsMenu entity = cmsMenuRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("CmsMenu", "id", id));
        entity.setIsActive("no");
        cmsMenuRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "cmsMenu", key = "#schoolId")
    public long count() {
        return cmsMenuRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
