package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.StaffRole;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.StaffRoleRepository;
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
public class StaffRoleService {

    private final StaffRoleRepository staffRoleRepository;

    @Transactional(readOnly = true)
    public List<StaffRole> getAll() {
        Long schoolId = getSchoolId();
        return staffRoleRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<StaffRole> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return staffRoleRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<StaffRole> getById(Long id) {
        Long schoolId = getSchoolId();
        return staffRoleRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "staffRole", allEntries = true)
    public StaffRole create(StaffRole entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return staffRoleRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "staffRole", allEntries = true)
    public StaffRole update(Long id, StaffRole entity) {
        StaffRole existing = staffRoleRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("StaffRole", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return staffRoleRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "staffRole", allEntries = true)
    public void delete(Long id) {
        StaffRole entity = staffRoleRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("StaffRole", "id", id));
        entity.setIsActive("no");
        staffRoleRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "staffRole", key = "#schoolId")
    public long count() {
        return staffRoleRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
