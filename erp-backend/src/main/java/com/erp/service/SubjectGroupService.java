package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.SubjectGroup;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.SubjectGroupRepository;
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
public class SubjectGroupService {

    private final SubjectGroupRepository subjectGroupRepository;

    @Transactional(readOnly = true)
    public List<SubjectGroup> getAll() {
        Long schoolId = getSchoolId();
        return subjectGroupRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<SubjectGroup> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return subjectGroupRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<SubjectGroup> getById(Long id) {
        Long schoolId = getSchoolId();
        return subjectGroupRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "subjectGroup", allEntries = true)
    public SubjectGroup create(SubjectGroup entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return subjectGroupRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "subjectGroup", allEntries = true)
    public SubjectGroup update(Long id, SubjectGroup entity) {
        SubjectGroup existing = subjectGroupRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("SubjectGroup", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return subjectGroupRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "subjectGroup", allEntries = true)
    public void delete(Long id) {
        SubjectGroup entity = subjectGroupRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("SubjectGroup", "id", id));
        entity.setIsActive("no");
        subjectGroupRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "subjectGroup", key = "#schoolId")
    public long count() {
        return subjectGroupRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
