package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ExtraFeeType;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ExtraFeeTypeRepository;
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
public class ExtraFeeTypeService {

    private final ExtraFeeTypeRepository extraFeeTypeRepository;

    @Transactional(readOnly = true)
    public List<ExtraFeeType> getAll() {
        Long schoolId = getSchoolId();
        return extraFeeTypeRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<ExtraFeeType> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return extraFeeTypeRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<ExtraFeeType> getById(Long id) {
        Long schoolId = getSchoolId();
        return extraFeeTypeRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "extraFeeType", allEntries = true)
    public ExtraFeeType create(ExtraFeeType entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return extraFeeTypeRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "extraFeeType", allEntries = true)
    public ExtraFeeType update(Long id, ExtraFeeType entity) {
        ExtraFeeType existing = extraFeeTypeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ExtraFeeType", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return extraFeeTypeRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "extraFeeType", allEntries = true)
    public void delete(Long id) {
        ExtraFeeType entity = extraFeeTypeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ExtraFeeType", "id", id));
        entity.setIsActive("no");
        extraFeeTypeRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "extraFeeType", key = "#schoolId")
    public long count() {
        return extraFeeTypeRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
