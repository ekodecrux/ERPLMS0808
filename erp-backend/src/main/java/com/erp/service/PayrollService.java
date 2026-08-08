package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Payroll;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.PayrollRepository;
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
public class PayrollService {

    private final PayrollRepository payrollRepository;

    @Transactional(readOnly = true)
    public List<Payroll> getAll() {
        Long schoolId = getSchoolId();
        return payrollRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Payroll> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return payrollRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Payroll> getById(Long id) {
        Long schoolId = getSchoolId();
        return payrollRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "payroll", allEntries = true)
    public Payroll create(Payroll entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return payrollRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "payroll", allEntries = true)
    public Payroll update(Long id, Payroll entity) {
        Payroll existing = payrollRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Payroll", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return payrollRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "payroll", allEntries = true)
    public void delete(Long id) {
        Payroll entity = payrollRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Payroll", "id", id));
        entity.setIsActive("no");
        payrollRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "payroll", key = "#schoolId")
    public long count() {
        return payrollRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
