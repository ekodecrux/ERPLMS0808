package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.IncomeHead;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.IncomeHeadRepository;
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
public class IncomeHeadService {

    private final IncomeHeadRepository incomeHeadRepository;

    @Transactional(readOnly = true)
    public List<IncomeHead> getAll() {
        Long schoolId = getSchoolId();
        return incomeHeadRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<IncomeHead> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return incomeHeadRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<IncomeHead> getById(Long id) {
        Long schoolId = getSchoolId();
        return incomeHeadRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "incomeHead", allEntries = true)
    public IncomeHead create(IncomeHead entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return incomeHeadRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "incomeHead", allEntries = true)
    public IncomeHead update(Long id, IncomeHead entity) {
        IncomeHead existing = incomeHeadRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("IncomeHead", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return incomeHeadRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "incomeHead", allEntries = true)
    public void delete(Long id) {
        IncomeHead entity = incomeHeadRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("IncomeHead", "id", id));
        entity.setIsActive("no");
        incomeHeadRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "incomeHead", key = "#schoolId")
    public long count() {
        return incomeHeadRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
