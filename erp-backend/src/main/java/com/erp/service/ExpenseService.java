package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Expense;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ExpenseRepository;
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
public class ExpenseService {

    private final ExpenseRepository expenseRepository;

    @Transactional(readOnly = true)
    public List<Expense> getAll() {
        Long schoolId = getSchoolId();
        return expenseRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Expense> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return expenseRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Expense> getById(Long id) {
        Long schoolId = getSchoolId();
        return expenseRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "expense", allEntries = true)
    public Expense create(Expense entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return expenseRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "expense", allEntries = true)
    public Expense update(Long id, Expense entity) {
        Expense existing = expenseRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Expense", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return expenseRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "expense", allEntries = true)
    public void delete(Long id) {
        Expense entity = expenseRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Expense", "id", id));
        entity.setIsActive("no");
        expenseRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "expense", key = "#schoolId")
    public long count() {
        return expenseRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
