package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Sync;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.SyncRepository;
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
public class SyncService {

    private final SyncRepository syncRepository;

    @Transactional(readOnly = true)
    public List<Sync> getAll() {
        Long schoolId = getSchoolId();
        return syncRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Sync> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return syncRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Sync> getById(Long id) {
        Long schoolId = getSchoolId();
        return syncRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "sync", allEntries = true)
    public Sync create(Sync entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return syncRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "sync", allEntries = true)
    public Sync update(Long id, Sync entity) {
        Sync existing = syncRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Sync", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return syncRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "sync", allEntries = true)
    public void delete(Long id) {
        Sync entity = syncRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Sync", "id", id));
        entity.setIsActive("no");
        syncRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "sync", key = "#schoolId")
    public long count() {
        return syncRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
