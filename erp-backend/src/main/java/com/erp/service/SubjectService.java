package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Subject;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.SubjectRepository;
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
public class SubjectService {

    private final SubjectRepository subjectRepository;

    @Transactional(readOnly = true)
    public List<Subject> getAll() {
        Long schoolId = getSchoolId();
        return subjectRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Subject> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return subjectRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Subject> getById(Long id) {
        Long schoolId = getSchoolId();
        return subjectRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "subject", allEntries = true)
    public Subject create(Subject entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return subjectRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "subject", allEntries = true)
    public Subject update(Long id, Subject entity) {
        Subject existing = subjectRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Subject", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return subjectRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "subject", allEntries = true)
    public void delete(Long id) {
        Subject entity = subjectRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Subject", "id", id));
        entity.setIsActive("no");
        subjectRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "subject", key = "#schoolId")
    public long count() {
        return subjectRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
