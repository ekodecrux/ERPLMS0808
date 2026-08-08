package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Syllabus;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.SyllabusRepository;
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
public class SyllabusService {

    private final SyllabusRepository syllabusRepository;

    @Transactional(readOnly = true)
    public List<Syllabus> getAll() {
        Long schoolId = getSchoolId();
        return syllabusRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Syllabus> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return syllabusRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Syllabus> getById(Long id) {
        Long schoolId = getSchoolId();
        return syllabusRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "syllabus", allEntries = true)
    public Syllabus create(Syllabus entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return syllabusRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "syllabus", allEntries = true)
    public Syllabus update(Long id, Syllabus entity) {
        Syllabus existing = syllabusRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Syllabus", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return syllabusRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "syllabus", allEntries = true)
    public void delete(Long id) {
        Syllabus entity = syllabusRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Syllabus", "id", id));
        entity.setIsActive("no");
        syllabusRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "syllabus", key = "#schoolId")
    public long count() {
        return syllabusRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
