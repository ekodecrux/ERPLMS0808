package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.FeeGroupType;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.FeeGroupTypeRepository;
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
public class FeeGroupTypeService {

    private final FeeGroupTypeRepository feeGroupTypeRepository;

    @Transactional(readOnly = true)
    public List<FeeGroupType> getAll() {
        Long schoolId = getSchoolId();
        return feeGroupTypeRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<FeeGroupType> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return feeGroupTypeRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<FeeGroupType> getById(Long id) {
        Long schoolId = getSchoolId();
        return feeGroupTypeRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "feeGroupType", allEntries = true)
    public FeeGroupType create(FeeGroupType entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return feeGroupTypeRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "feeGroupType", allEntries = true)
    public FeeGroupType update(Long id, FeeGroupType entity) {
        FeeGroupType existing = feeGroupTypeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("FeeGroupType", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return feeGroupTypeRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "feeGroupType", allEntries = true)
    public void delete(Long id) {
        FeeGroupType entity = feeGroupTypeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("FeeGroupType", "id", id));
        entity.setIsActive("no");
        feeGroupTypeRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "feeGroupType", key = "#schoolId")
    public long count() {
        return feeGroupTypeRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
