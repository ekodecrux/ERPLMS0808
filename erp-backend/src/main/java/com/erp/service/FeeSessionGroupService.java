package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.FeeSessionGroup;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.FeeSessionGroupRepository;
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
public class FeeSessionGroupService {

    private final FeeSessionGroupRepository feeSessionGroupRepository;

    @Transactional(readOnly = true)
    public List<FeeSessionGroup> getAll() {
        Long schoolId = getSchoolId();
        return feeSessionGroupRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<FeeSessionGroup> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return feeSessionGroupRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<FeeSessionGroup> getById(Long id) {
        Long schoolId = getSchoolId();
        return feeSessionGroupRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "feeSessionGroup", allEntries = true)
    public FeeSessionGroup create(FeeSessionGroup entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return feeSessionGroupRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "feeSessionGroup", allEntries = true)
    public FeeSessionGroup update(Long id, FeeSessionGroup entity) {
        FeeSessionGroup existing = feeSessionGroupRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("FeeSessionGroup", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return feeSessionGroupRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "feeSessionGroup", allEntries = true)
    public void delete(Long id) {
        FeeSessionGroup entity = feeSessionGroupRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("FeeSessionGroup", "id", id));
        entity.setIsActive("no");
        feeSessionGroupRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "feeSessionGroup", key = "#schoolId")
    public long count() {
        return feeSessionGroupRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
