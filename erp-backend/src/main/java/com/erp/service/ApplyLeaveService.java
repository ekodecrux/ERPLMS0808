package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ApplyLeave;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ApplyLeaveRepository;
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
public class ApplyLeaveService {

    private final ApplyLeaveRepository applyLeaveRepository;

    @Transactional(readOnly = true)
    public List<ApplyLeave> getAll() {
        Long schoolId = getSchoolId();
        return applyLeaveRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<ApplyLeave> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return applyLeaveRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<ApplyLeave> getById(Long id) {
        Long schoolId = getSchoolId();
        return applyLeaveRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "applyLeave", allEntries = true)
    public ApplyLeave create(ApplyLeave entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return applyLeaveRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "applyLeave", allEntries = true)
    public ApplyLeave update(Long id, ApplyLeave entity) {
        ApplyLeave existing = applyLeaveRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ApplyLeave", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return applyLeaveRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "applyLeave", allEntries = true)
    public void delete(Long id) {
        ApplyLeave entity = applyLeaveRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ApplyLeave", "id", id));
        entity.setIsActive("no");
        applyLeaveRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "applyLeave", key = "#schoolId")
    public long count() {
        return applyLeaveRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
