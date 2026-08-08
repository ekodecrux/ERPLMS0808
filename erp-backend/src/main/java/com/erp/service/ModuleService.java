package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Module;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ModuleRepository;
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
public class ModuleService {

    private final ModuleRepository moduleRepository;

    @Transactional(readOnly = true)
    public List<Module> getAll() {
        Long schoolId = getSchoolId();
        return moduleRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Module> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return moduleRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Module> getById(Long id) {
        Long schoolId = getSchoolId();
        return moduleRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "module", allEntries = true)
    public Module create(Module entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return moduleRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "module", allEntries = true)
    public Module update(Long id, Module entity) {
        Module existing = moduleRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Module", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return moduleRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "module", allEntries = true)
    public void delete(Long id) {
        Module entity = moduleRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Module", "id", id));
        entity.setIsActive("no");
        moduleRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "module", key = "#schoolId")
    public long count() {
        return moduleRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
