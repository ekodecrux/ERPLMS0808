package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.StudentSession;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.StudentSessionRepository;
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
public class StudentSessionService {

    private final StudentSessionRepository studentSessionRepository;

    @Transactional(readOnly = true)
    public List<StudentSession> getAll() {
        Long schoolId = getSchoolId();
        return studentSessionRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<StudentSession> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return studentSessionRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<StudentSession> getById(Long id) {
        Long schoolId = getSchoolId();
        return studentSessionRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "studentSession", allEntries = true)
    public StudentSession create(StudentSession entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return studentSessionRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "studentSession", allEntries = true)
    public StudentSession update(Long id, StudentSession entity) {
        StudentSession existing = studentSessionRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("StudentSession", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return studentSessionRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "studentSession", allEntries = true)
    public void delete(Long id) {
        StudentSession entity = studentSessionRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("StudentSession", "id", id));
        entity.setIsActive("no");
        studentSessionRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "studentSession", key = "#schoolId")
    public long count() {
        return studentSessionRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
