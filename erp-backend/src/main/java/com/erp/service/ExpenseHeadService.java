package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ExpenseHead;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ExpenseHeadRepository;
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
public class ExpenseHeadService {

    private final ExpenseHeadRepository expenseHeadRepository;

    @Transactional(readOnly = true)
    public List<ExpenseHead> getAll() {
        Long schoolId = getSchoolId();
        return expenseHeadRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<ExpenseHead> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return expenseHeadRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<ExpenseHead> getById(Long id) {
        Long schoolId = getSchoolId();
        return expenseHeadRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "expenseHead", allEntries = true)
    public ExpenseHead create(ExpenseHead entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return expenseHeadRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "expenseHead", allEntries = true)
    public ExpenseHead update(Long id, ExpenseHead entity) {
        ExpenseHead existing = expenseHeadRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ExpenseHead", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return expenseHeadRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "expenseHead", allEntries = true)
    public void delete(Long id) {
        ExpenseHead entity = expenseHeadRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ExpenseHead", "id", id));
        entity.setIsActive("no");
        expenseHeadRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "expenseHead", key = "#schoolId")
    public long count() {
        return expenseHeadRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
