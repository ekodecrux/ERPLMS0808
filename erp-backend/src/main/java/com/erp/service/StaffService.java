package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Staff;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.StaffRepository;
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
public class StaffService {

    private final StaffRepository staffRepository;

    @Transactional(readOnly = true)
    public List<Staff> getAll() {
        Long schoolId = getSchoolId();
        return staffRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Staff> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return staffRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Staff> getById(Long id) {
        Long schoolId = getSchoolId();
        return staffRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "staff", allEntries = true)
    public Staff create(Staff entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return staffRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "staff", allEntries = true)
    public Staff update(Long id, Staff entity) {
        Staff existing = staffRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Staff", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return staffRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "staff", allEntries = true)
    public void delete(Long id) {
        Staff entity = staffRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Staff", "id", id));
        entity.setIsActive("no");
        staffRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "staff", key = "#schoolId")
    public long count() {
        return staffRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
