package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Marksheet;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.MarksheetRepository;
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
public class MarksheetService {

    private final MarksheetRepository marksheetRepository;

    @Transactional(readOnly = true)
    public List<Marksheet> getAll() {
        Long schoolId = getSchoolId();
        return marksheetRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Marksheet> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return marksheetRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Marksheet> getById(Long id) {
        Long schoolId = getSchoolId();
        return marksheetRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "marksheet", allEntries = true)
    public Marksheet create(Marksheet entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return marksheetRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "marksheet", allEntries = true)
    public Marksheet update(Long id, Marksheet entity) {
        Marksheet existing = marksheetRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Marksheet", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return marksheetRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "marksheet", allEntries = true)
    public void delete(Long id) {
        Marksheet entity = marksheetRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Marksheet", "id", id));
        entity.setIsActive("no");
        marksheetRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "marksheet", key = "#schoolId")
    public long count() {
        return marksheetRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
