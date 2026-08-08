package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.FeeCategory;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.FeeCategoryRepository;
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
public class FeeCategoryService {

    private final FeeCategoryRepository feeCategoryRepository;

    @Transactional(readOnly = true)
    public List<FeeCategory> getAll() {
        Long schoolId = getSchoolId();
        return feeCategoryRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<FeeCategory> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return feeCategoryRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<FeeCategory> getById(Long id) {
        Long schoolId = getSchoolId();
        return feeCategoryRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "feeCategory", allEntries = true)
    public FeeCategory create(FeeCategory entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return feeCategoryRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "feeCategory", allEntries = true)
    public FeeCategory update(Long id, FeeCategory entity) {
        FeeCategory existing = feeCategoryRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("FeeCategory", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return feeCategoryRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "feeCategory", allEntries = true)
    public void delete(Long id) {
        FeeCategory entity = feeCategoryRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("FeeCategory", "id", id));
        entity.setIsActive("no");
        feeCategoryRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "feeCategory", key = "#schoolId")
    public long count() {
        return feeCategoryRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
