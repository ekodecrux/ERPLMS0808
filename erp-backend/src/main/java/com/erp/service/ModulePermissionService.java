package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ModulePermission;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ModulePermissionRepository;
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
public class ModulePermissionService {

    private final ModulePermissionRepository modulePermissionRepository;

    @Transactional(readOnly = true)
    public List<ModulePermission> getAll() {
        Long schoolId = getSchoolId();
        return modulePermissionRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<ModulePermission> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return modulePermissionRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<ModulePermission> getById(Long id) {
        Long schoolId = getSchoolId();
        return modulePermissionRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "modulePermission", allEntries = true)
    public ModulePermission create(ModulePermission entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return modulePermissionRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "modulePermission", allEntries = true)
    public ModulePermission update(Long id, ModulePermission entity) {
        ModulePermission existing = modulePermissionRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ModulePermission", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return modulePermissionRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "modulePermission", allEntries = true)
    public void delete(Long id) {
        ModulePermission entity = modulePermissionRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ModulePermission", "id", id));
        entity.setIsActive("no");
        modulePermissionRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "modulePermission", key = "#schoolId")
    public long count() {
        return modulePermissionRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
