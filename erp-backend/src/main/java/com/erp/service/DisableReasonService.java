package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.DisableReason;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.DisableReasonRepository;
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
public class DisableReasonService {

    private final DisableReasonRepository disableReasonRepository;

    @Transactional(readOnly = true)
    public List<DisableReason> getAll() {
        Long schoolId = getSchoolId();
        return disableReasonRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<DisableReason> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return disableReasonRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<DisableReason> getById(Long id) {
        Long schoolId = getSchoolId();
        return disableReasonRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "disableReason", allEntries = true)
    public DisableReason create(DisableReason entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return disableReasonRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "disableReason", allEntries = true)
    public DisableReason update(Long id, DisableReason entity) {
        DisableReason existing = disableReasonRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("DisableReason", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return disableReasonRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "disableReason", allEntries = true)
    public void delete(Long id) {
        DisableReason entity = disableReasonRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("DisableReason", "id", id));
        entity.setIsActive("no");
        disableReasonRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "disableReason", key = "#schoolId")
    public long count() {
        return disableReasonRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
