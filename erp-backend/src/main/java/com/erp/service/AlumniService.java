package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Alumni;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.AlumniRepository;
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
public class AlumniService {

    private final AlumniRepository alumniRepository;

    @Transactional(readOnly = true)
    public List<Alumni> getAll() {
        Long schoolId = getSchoolId();
        return alumniRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Alumni> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return alumniRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Alumni> getById(Long id) {
        Long schoolId = getSchoolId();
        return alumniRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "alumni", allEntries = true)
    public Alumni create(Alumni entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return alumniRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "alumni", allEntries = true)
    public Alumni update(Long id, Alumni entity) {
        Alumni existing = alumniRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Alumni", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return alumniRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "alumni", allEntries = true)
    public void delete(Long id) {
        Alumni entity = alumniRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Alumni", "id", id));
        entity.setIsActive("no");
        alumniRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "alumni", key = "#schoolId")
    public long count() {
        return alumniRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
