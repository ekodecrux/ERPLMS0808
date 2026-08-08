package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.RolePermission;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.RolePermissionRepository;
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
public class RolePermissionService {

    private final RolePermissionRepository rolePermissionRepository;

    @Transactional(readOnly = true)
    public List<RolePermission> getAll() {
        Long schoolId = getSchoolId();
        return rolePermissionRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<RolePermission> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return rolePermissionRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<RolePermission> getById(Long id) {
        Long schoolId = getSchoolId();
        return rolePermissionRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "rolePermission", allEntries = true)
    public RolePermission create(RolePermission entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return rolePermissionRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "rolePermission", allEntries = true)
    public RolePermission update(Long id, RolePermission entity) {
        RolePermission existing = rolePermissionRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("RolePermission", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return rolePermissionRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "rolePermission", allEntries = true)
    public void delete(Long id) {
        RolePermission entity = rolePermissionRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("RolePermission", "id", id));
        entity.setIsActive("no");
        rolePermissionRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "rolePermission", key = "#schoolId")
    public long count() {
        return rolePermissionRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
