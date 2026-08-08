package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Role;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.RoleRepository;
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
public class RoleService {

    private final RoleRepository roleRepository;

    @Transactional(readOnly = true)
    public List<Role> getAll() {
        Long schoolId = getSchoolId();
        return roleRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Role> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return roleRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Role> getById(Long id) {
        Long schoolId = getSchoolId();
        return roleRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "role", allEntries = true)
    public Role create(Role entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return roleRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "role", allEntries = true)
    public Role update(Long id, Role entity) {
        Role existing = roleRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Role", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return roleRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "role", allEntries = true)
    public void delete(Long id) {
        Role entity = roleRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Role", "id", id));
        entity.setIsActive("no");
        roleRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "role", key = "#schoolId")
    public long count() {
        return roleRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
