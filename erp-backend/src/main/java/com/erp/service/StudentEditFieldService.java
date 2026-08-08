package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.StudentEditField;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.StudentEditFieldRepository;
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
public class StudentEditFieldService {

    private final StudentEditFieldRepository studentEditFieldRepository;

    @Transactional(readOnly = true)
    public List<StudentEditField> getAll() {
        Long schoolId = getSchoolId();
        return studentEditFieldRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<StudentEditField> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return studentEditFieldRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<StudentEditField> getById(Long id) {
        Long schoolId = getSchoolId();
        return studentEditFieldRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "studentEditField", allEntries = true)
    public StudentEditField create(StudentEditField entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return studentEditFieldRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "studentEditField", allEntries = true)
    public StudentEditField update(Long id, StudentEditField entity) {
        StudentEditField existing = studentEditFieldRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("StudentEditField", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return studentEditFieldRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "studentEditField", allEntries = true)
    public void delete(Long id) {
        StudentEditField entity = studentEditFieldRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("StudentEditField", "id", id));
        entity.setIsActive("no");
        studentEditFieldRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "studentEditField", key = "#schoolId")
    public long count() {
        return studentEditFieldRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
