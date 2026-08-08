package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.UserPermission;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.UserPermissionRepository;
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
public class UserPermissionService {

    private final UserPermissionRepository userPermissionRepository;

    @Transactional(readOnly = true)
    public List<UserPermission> getAll() {
        Long schoolId = getSchoolId();
        return userPermissionRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<UserPermission> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return userPermissionRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<UserPermission> getById(Long id) {
        Long schoolId = getSchoolId();
        return userPermissionRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "userPermission", allEntries = true)
    public UserPermission create(UserPermission entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return userPermissionRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "userPermission", allEntries = true)
    public UserPermission update(Long id, UserPermission entity) {
        UserPermission existing = userPermissionRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("UserPermission", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return userPermissionRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "userPermission", allEntries = true)
    public void delete(Long id) {
        UserPermission entity = userPermissionRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("UserPermission", "id", id));
        entity.setIsActive("no");
        userPermissionRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "userPermission", key = "#schoolId")
    public long count() {
        return userPermissionRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
