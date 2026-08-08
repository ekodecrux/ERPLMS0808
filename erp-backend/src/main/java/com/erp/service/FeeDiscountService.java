package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.FeeDiscount;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.FeeDiscountRepository;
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
public class FeeDiscountService {

    private final FeeDiscountRepository feeDiscountRepository;

    @Transactional(readOnly = true)
    public List<FeeDiscount> getAll() {
        Long schoolId = getSchoolId();
        return feeDiscountRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<FeeDiscount> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return feeDiscountRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<FeeDiscount> getById(Long id) {
        Long schoolId = getSchoolId();
        return feeDiscountRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "feeDiscount", allEntries = true)
    public FeeDiscount create(FeeDiscount entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return feeDiscountRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "feeDiscount", allEntries = true)
    public FeeDiscount update(Long id, FeeDiscount entity) {
        FeeDiscount existing = feeDiscountRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("FeeDiscount", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return feeDiscountRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "feeDiscount", allEntries = true)
    public void delete(Long id) {
        FeeDiscount entity = feeDiscountRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("FeeDiscount", "id", id));
        entity.setIsActive("no");
        feeDiscountRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "feeDiscount", key = "#schoolId")
    public long count() {
        return feeDiscountRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
