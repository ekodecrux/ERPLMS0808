package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Accountant;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.AccountantRepository;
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
public class AccountantService {

    private final AccountantRepository accountantRepository;

    @Transactional(readOnly = true)
    public List<Accountant> getAll() {
        Long schoolId = getSchoolId();
        return accountantRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Accountant> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return accountantRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Accountant> getById(Long id) {
        Long schoolId = getSchoolId();
        return accountantRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "accountant", allEntries = true)
    public Accountant create(Accountant entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return accountantRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "accountant", allEntries = true)
    public Accountant update(Long id, Accountant entity) {
        Accountant existing = accountantRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Accountant", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return accountantRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "accountant", allEntries = true)
    public void delete(Long id) {
        Accountant entity = accountantRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Accountant", "id", id));
        entity.setIsActive("no");
        accountantRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "accountant", key = "#schoolId")
    public long count() {
        return accountantRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
