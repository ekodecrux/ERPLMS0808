package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.StudentTransportFee;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.StudentTransportFeeRepository;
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
public class StudentTransportFeeService {

    private final StudentTransportFeeRepository studentTransportFeeRepository;

    @Transactional(readOnly = true)
    public List<StudentTransportFee> getAll() {
        Long schoolId = getSchoolId();
        return studentTransportFeeRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<StudentTransportFee> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return studentTransportFeeRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<StudentTransportFee> getById(Long id) {
        Long schoolId = getSchoolId();
        return studentTransportFeeRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "studentTransportFee", allEntries = true)
    public StudentTransportFee create(StudentTransportFee entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return studentTransportFeeRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "studentTransportFee", allEntries = true)
    public StudentTransportFee update(Long id, StudentTransportFee entity) {
        StudentTransportFee existing = studentTransportFeeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("StudentTransportFee", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return studentTransportFeeRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "studentTransportFee", allEntries = true)
    public void delete(Long id) {
        StudentTransportFee entity = studentTransportFeeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("StudentTransportFee", "id", id));
        entity.setIsActive("no");
        studentTransportFeeRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "studentTransportFee", key = "#schoolId")
    public long count() {
        return studentTransportFeeRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
