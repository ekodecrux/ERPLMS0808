package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.FeeType;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.FeeTypeRepository;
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
public class FeeTypeService {

    private final FeeTypeRepository feeTypeRepository;

    @Transactional(readOnly = true)
    public List<FeeType> getAll() {
        Long schoolId = getSchoolId();
        return feeTypeRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<FeeType> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return feeTypeRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<FeeType> getById(Long id) {
        Long schoolId = getSchoolId();
        return feeTypeRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "feeType", allEntries = true)
    public FeeType create(FeeType entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return feeTypeRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "feeType", allEntries = true)
    public FeeType update(Long id, FeeType entity) {
        FeeType existing = feeTypeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("FeeType", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return feeTypeRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "feeType", allEntries = true)
    public void delete(Long id) {
        FeeType entity = feeTypeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("FeeType", "id", id));
        entity.setIsActive("no");
        feeTypeRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "feeType", key = "#schoolId")
    public long count() {
        return feeTypeRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
