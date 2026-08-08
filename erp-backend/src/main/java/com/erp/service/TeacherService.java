package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Teacher;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.TeacherRepository;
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
public class TeacherService {

    private final TeacherRepository teacherRepository;

    @Transactional(readOnly = true)
    public List<Teacher> getAll() {
        Long schoolId = getSchoolId();
        return teacherRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Teacher> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return teacherRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Teacher> getById(Long id) {
        Long schoolId = getSchoolId();
        return teacherRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "teacher", allEntries = true)
    public Teacher create(Teacher entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return teacherRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "teacher", allEntries = true)
    public Teacher update(Long id, Teacher entity) {
        Teacher existing = teacherRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Teacher", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return teacherRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "teacher", allEntries = true)
    public void delete(Long id) {
        Teacher entity = teacherRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Teacher", "id", id));
        entity.setIsActive("no");
        teacherRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "teacher", key = "#schoolId")
    public long count() {
        return teacherRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
