package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.VisitorPurpose;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.VisitorPurposeRepository;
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
public class VisitorPurposeService {

    private final VisitorPurposeRepository visitorPurposeRepository;

    @Transactional(readOnly = true)
    public List<VisitorPurpose> getAll() {
        Long schoolId = getSchoolId();
        return visitorPurposeRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<VisitorPurpose> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return visitorPurposeRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<VisitorPurpose> getById(Long id) {
        Long schoolId = getSchoolId();
        return visitorPurposeRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "visitorPurpose", allEntries = true)
    public VisitorPurpose create(VisitorPurpose entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return visitorPurposeRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "visitorPurpose", allEntries = true)
    public VisitorPurpose update(Long id, VisitorPurpose entity) {
        VisitorPurpose existing = visitorPurposeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("VisitorPurpose", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return visitorPurposeRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "visitorPurpose", allEntries = true)
    public void delete(Long id) {
        VisitorPurpose entity = visitorPurposeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("VisitorPurpose", "id", id));
        entity.setIsActive("no");
        visitorPurposeRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "visitorPurpose", key = "#schoolId")
    public long count() {
        return visitorPurposeRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
