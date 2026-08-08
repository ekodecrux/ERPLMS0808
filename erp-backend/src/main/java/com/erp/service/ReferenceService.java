package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Reference;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ReferenceRepository;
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
public class ReferenceService {

    private final ReferenceRepository referenceRepository;

    @Transactional(readOnly = true)
    public List<Reference> getAll() {
        Long schoolId = getSchoolId();
        return referenceRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Reference> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return referenceRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Reference> getById(Long id) {
        Long schoolId = getSchoolId();
        return referenceRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "reference", allEntries = true)
    public Reference create(Reference entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return referenceRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "reference", allEntries = true)
    public Reference update(Long id, Reference entity) {
        Reference existing = referenceRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Reference", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return referenceRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "reference", allEntries = true)
    public void delete(Long id) {
        Reference entity = referenceRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Reference", "id", id));
        entity.setIsActive("no");
        referenceRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "reference", key = "#schoolId")
    public long count() {
        return referenceRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
