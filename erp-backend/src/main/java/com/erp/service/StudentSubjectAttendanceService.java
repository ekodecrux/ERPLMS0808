package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.StudentSubjectAttendance;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.StudentSubjectAttendanceRepository;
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
public class StudentSubjectAttendanceService {

    private final StudentSubjectAttendanceRepository studentSubjectAttendanceRepository;

    @Transactional(readOnly = true)
    public List<StudentSubjectAttendance> getAll() {
        Long schoolId = getSchoolId();
        return studentSubjectAttendanceRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<StudentSubjectAttendance> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return studentSubjectAttendanceRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<StudentSubjectAttendance> getById(Long id) {
        Long schoolId = getSchoolId();
        return studentSubjectAttendanceRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "studentSubjectAttendance", allEntries = true)
    public StudentSubjectAttendance create(StudentSubjectAttendance entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return studentSubjectAttendanceRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "studentSubjectAttendance", allEntries = true)
    public StudentSubjectAttendance update(Long id, StudentSubjectAttendance entity) {
        StudentSubjectAttendance existing = studentSubjectAttendanceRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("StudentSubjectAttendance", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return studentSubjectAttendanceRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "studentSubjectAttendance", allEntries = true)
    public void delete(Long id) {
        StudentSubjectAttendance entity = studentSubjectAttendanceRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("StudentSubjectAttendance", "id", id));
        entity.setIsActive("no");
        studentSubjectAttendanceRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "studentSubjectAttendance", key = "#schoolId")
    public long count() {
        return studentSubjectAttendanceRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
