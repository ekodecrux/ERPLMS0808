package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Designation;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.DesignationRepository;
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
public class DesignationService {

    private final DesignationRepository designationRepository;

    @Transactional(readOnly = true)
    public List<Designation> getAll() {
        Long schoolId = getSchoolId();
        return designationRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Designation> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return designationRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Designation> getById(Long id) {
        Long schoolId = getSchoolId();
        return designationRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "designation", allEntries = true)
    public Designation create(Designation entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return designationRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "designation", allEntries = true)
    public Designation update(Long id, Designation entity) {
        Designation existing = designationRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Designation", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return designationRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "designation", allEntries = true)
    public void delete(Long id) {
        Designation entity = designationRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Designation", "id", id));
        entity.setIsActive("no");
        designationRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "designation", key = "#schoolId")
    public long count() {
        return designationRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
