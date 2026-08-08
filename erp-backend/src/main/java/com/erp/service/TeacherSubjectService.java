package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.TeacherSubject;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.TeacherSubjectRepository;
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
public class TeacherSubjectService {

    private final TeacherSubjectRepository teacherSubjectRepository;

    @Transactional(readOnly = true)
    public List<TeacherSubject> getAll() {
        Long schoolId = getSchoolId();
        return teacherSubjectRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<TeacherSubject> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return teacherSubjectRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<TeacherSubject> getById(Long id) {
        Long schoolId = getSchoolId();
        return teacherSubjectRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "teacherSubject", allEntries = true)
    public TeacherSubject create(TeacherSubject entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return teacherSubjectRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "teacherSubject", allEntries = true)
    public TeacherSubject update(Long id, TeacherSubject entity) {
        TeacherSubject existing = teacherSubjectRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("TeacherSubject", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return teacherSubjectRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "teacherSubject", allEntries = true)
    public void delete(Long id) {
        TeacherSubject entity = teacherSubjectRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("TeacherSubject", "id", id));
        entity.setIsActive("no");
        teacherSubjectRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "teacherSubject", key = "#schoolId")
    public long count() {
        return teacherSubjectRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
