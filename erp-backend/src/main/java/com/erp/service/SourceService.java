package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Source;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.SourceRepository;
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
public class SourceService {

    private final SourceRepository sourceRepository;

    @Transactional(readOnly = true)
    public List<Source> getAll() {
        Long schoolId = getSchoolId();
        return sourceRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Source> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return sourceRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Source> getById(Long id) {
        Long schoolId = getSchoolId();
        return sourceRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "source", allEntries = true)
    public Source create(Source entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return sourceRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "source", allEntries = true)
    public Source update(Long id, Source entity) {
        Source existing = sourceRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Source", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return sourceRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "source", allEntries = true)
    public void delete(Long id) {
        Source entity = sourceRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Source", "id", id));
        entity.setIsActive("no");
        sourceRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "source", key = "#schoolId")
    public long count() {
        return sourceRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
