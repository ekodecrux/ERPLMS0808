package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Income;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.IncomeRepository;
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
public class IncomeService {

    private final IncomeRepository incomeRepository;

    @Transactional(readOnly = true)
    public List<Income> getAll() {
        Long schoolId = getSchoolId();
        return incomeRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Income> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return incomeRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Income> getById(Long id) {
        Long schoolId = getSchoolId();
        return incomeRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "income", allEntries = true)
    public Income create(Income entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return incomeRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "income", allEntries = true)
    public Income update(Long id, Income entity) {
        Income existing = incomeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Income", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return incomeRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "income", allEntries = true)
    public void delete(Long id) {
        Income entity = incomeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Income", "id", id));
        entity.setIsActive("no");
        incomeRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "income", key = "#schoolId")
    public long count() {
        return incomeRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
