package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.StudentFeeMaster;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.StudentFeeMasterRepository;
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
public class StudentFeeMasterService {

    private final StudentFeeMasterRepository studentFeeMasterRepository;

    @Transactional(readOnly = true)
    public List<StudentFeeMaster> getAll() {
        Long schoolId = getSchoolId();
        return studentFeeMasterRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<StudentFeeMaster> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return studentFeeMasterRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<StudentFeeMaster> getById(Long id) {
        Long schoolId = getSchoolId();
        return studentFeeMasterRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "studentFeeMaster", allEntries = true)
    public StudentFeeMaster create(StudentFeeMaster entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return studentFeeMasterRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "studentFeeMaster", allEntries = true)
    public StudentFeeMaster update(Long id, StudentFeeMaster entity) {
        StudentFeeMaster existing = studentFeeMasterRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("StudentFeeMaster", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return studentFeeMasterRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "studentFeeMaster", allEntries = true)
    public void delete(Long id) {
        StudentFeeMaster entity = studentFeeMasterRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("StudentFeeMaster", "id", id));
        entity.setIsActive("no");
        studentFeeMasterRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "studentFeeMaster", key = "#schoolId")
    public long count() {
        return studentFeeMasterRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
