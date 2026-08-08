package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.StudentIdCard;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.StudentIdCardRepository;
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
public class StudentIdCardService {

    private final StudentIdCardRepository studentIdCardRepository;

    @Transactional(readOnly = true)
    public List<StudentIdCard> getAll() {
        Long schoolId = getSchoolId();
        return studentIdCardRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<StudentIdCard> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return studentIdCardRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<StudentIdCard> getById(Long id) {
        Long schoolId = getSchoolId();
        return studentIdCardRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "studentIdCard", allEntries = true)
    public StudentIdCard create(StudentIdCard entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return studentIdCardRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "studentIdCard", allEntries = true)
    public StudentIdCard update(Long id, StudentIdCard entity) {
        StudentIdCard existing = studentIdCardRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("StudentIdCard", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return studentIdCardRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "studentIdCard", allEntries = true)
    public void delete(Long id) {
        StudentIdCard entity = studentIdCardRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("StudentIdCard", "id", id));
        entity.setIsActive("no");
        studentIdCardRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "studentIdCard", key = "#schoolId")
    public long count() {
        return studentIdCardRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
