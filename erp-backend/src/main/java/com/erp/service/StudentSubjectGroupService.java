package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.StudentSubjectGroup;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.StudentSubjectGroupRepository;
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
public class StudentSubjectGroupService {

    private final StudentSubjectGroupRepository studentSubjectGroupRepository;

    @Transactional(readOnly = true)
    public List<StudentSubjectGroup> getAll() {
        Long schoolId = getSchoolId();
        return studentSubjectGroupRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<StudentSubjectGroup> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return studentSubjectGroupRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<StudentSubjectGroup> getById(Long id) {
        Long schoolId = getSchoolId();
        return studentSubjectGroupRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "studentSubjectGroup", allEntries = true)
    public StudentSubjectGroup create(StudentSubjectGroup entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return studentSubjectGroupRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "studentSubjectGroup", allEntries = true)
    public StudentSubjectGroup update(Long id, StudentSubjectGroup entity) {
        StudentSubjectGroup existing = studentSubjectGroupRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("StudentSubjectGroup", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return studentSubjectGroupRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "studentSubjectGroup", allEntries = true)
    public void delete(Long id) {
        StudentSubjectGroup entity = studentSubjectGroupRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("StudentSubjectGroup", "id", id));
        entity.setIsActive("no");
        studentSubjectGroupRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "studentSubjectGroup", key = "#schoolId")
    public long count() {
        return studentSubjectGroupRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
