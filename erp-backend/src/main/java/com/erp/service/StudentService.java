package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Student;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.StudentRepository;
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
public class StudentService {

    private final StudentRepository studentRepository;

    @Transactional(readOnly = true)
    public List<Student> getAll() {
        Long schoolId = getSchoolId();
        return studentRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Student> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return studentRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Student> getById(Long id) {
        Long schoolId = getSchoolId();
        return studentRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "student", allEntries = true)
    public Student create(Student entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return studentRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "student", allEntries = true)
    public Student update(Long id, Student entity) {
        Student existing = studentRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Student", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return studentRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "student", allEntries = true)
    public void delete(Long id) {
        Student entity = studentRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Student", "id", id));
        entity.setIsActive("no");
        studentRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "student", key = "#schoolId")
    public long count() {
        return studentRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
