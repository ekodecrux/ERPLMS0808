package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Visitor;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.VisitorRepository;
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
public class VisitorService {

    private final VisitorRepository visitorRepository;

    @Transactional(readOnly = true)
    public List<Visitor> getAll() {
        Long schoolId = getSchoolId();
        return visitorRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Visitor> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return visitorRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Visitor> getById(Long id) {
        Long schoolId = getSchoolId();
        return visitorRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "visitor", allEntries = true)
    public Visitor create(Visitor entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return visitorRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "visitor", allEntries = true)
    public Visitor update(Long id, Visitor entity) {
        Visitor existing = visitorRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Visitor", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return visitorRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "visitor", allEntries = true)
    public void delete(Long id) {
        Visitor entity = visitorRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Visitor", "id", id));
        entity.setIsActive("no");
        visitorRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "visitor", key = "#schoolId")
    public long count() {
        return visitorRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
