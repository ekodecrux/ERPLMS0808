package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ClassTeacher;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ClassTeacherRepository;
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
public class ClassTeacherService {

    private final ClassTeacherRepository classTeacherRepository;

    @Transactional(readOnly = true)
    public List<ClassTeacher> getAll() {
        Long schoolId = getSchoolId();
        return classTeacherRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<ClassTeacher> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return classTeacherRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<ClassTeacher> getById(Long id) {
        Long schoolId = getSchoolId();
        return classTeacherRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "classTeacher", allEntries = true)
    public ClassTeacher create(ClassTeacher entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return classTeacherRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "classTeacher", allEntries = true)
    public ClassTeacher update(Long id, ClassTeacher entity) {
        ClassTeacher existing = classTeacherRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ClassTeacher", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return classTeacherRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "classTeacher", allEntries = true)
    public void delete(Long id) {
        ClassTeacher entity = classTeacherRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ClassTeacher", "id", id));
        entity.setIsActive("no");
        classTeacherRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "classTeacher", key = "#schoolId")
    public long count() {
        return classTeacherRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
