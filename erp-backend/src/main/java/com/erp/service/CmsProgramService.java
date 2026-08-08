package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.CmsProgram;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.CmsProgramRepository;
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
public class CmsProgramService {

    private final CmsProgramRepository cmsProgramRepository;

    @Transactional(readOnly = true)
    public List<CmsProgram> getAll() {
        Long schoolId = getSchoolId();
        return cmsProgramRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<CmsProgram> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return cmsProgramRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<CmsProgram> getById(Long id) {
        Long schoolId = getSchoolId();
        return cmsProgramRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "cmsProgram", allEntries = true)
    public CmsProgram create(CmsProgram entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return cmsProgramRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "cmsProgram", allEntries = true)
    public CmsProgram update(Long id, CmsProgram entity) {
        CmsProgram existing = cmsProgramRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("CmsProgram", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return cmsProgramRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "cmsProgram", allEntries = true)
    public void delete(Long id) {
        CmsProgram entity = cmsProgramRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("CmsProgram", "id", id));
        entity.setIsActive("no");
        cmsProgramRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "cmsProgram", key = "#schoolId")
    public long count() {
        return cmsProgramRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
