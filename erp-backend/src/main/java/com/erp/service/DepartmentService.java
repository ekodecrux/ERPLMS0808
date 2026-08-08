package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Department;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.DepartmentRepository;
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
public class DepartmentService {

    private final DepartmentRepository departmentRepository;

    @Transactional(readOnly = true)
    public List<Department> getAll() {
        Long schoolId = getSchoolId();
        return departmentRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Department> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return departmentRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Department> getById(Long id) {
        Long schoolId = getSchoolId();
        return departmentRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "department", allEntries = true)
    public Department create(Department entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return departmentRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "department", allEntries = true)
    public Department update(Long id, Department entity) {
        Department existing = departmentRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Department", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return departmentRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "department", allEntries = true)
    public void delete(Long id) {
        Department entity = departmentRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Department", "id", id));
        entity.setIsActive("no");
        departmentRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "department", key = "#schoolId")
    public long count() {
        return departmentRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
