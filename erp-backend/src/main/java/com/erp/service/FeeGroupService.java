package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.FeeGroup;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.FeeGroupRepository;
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
public class FeeGroupService {

    private final FeeGroupRepository feeGroupRepository;

    @Transactional(readOnly = true)
    public List<FeeGroup> getAll() {
        Long schoolId = getSchoolId();
        return feeGroupRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<FeeGroup> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return feeGroupRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<FeeGroup> getById(Long id) {
        Long schoolId = getSchoolId();
        return feeGroupRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "feeGroup", allEntries = true)
    public FeeGroup create(FeeGroup entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return feeGroupRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "feeGroup", allEntries = true)
    public FeeGroup update(Long id, FeeGroup entity) {
        FeeGroup existing = feeGroupRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("FeeGroup", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return feeGroupRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "feeGroup", allEntries = true)
    public void delete(Long id) {
        FeeGroup entity = feeGroupRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("FeeGroup", "id", id));
        entity.setIsActive("no");
        feeGroupRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "feeGroup", key = "#schoolId")
    public long count() {
        return feeGroupRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
