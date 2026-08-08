package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Mark;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.MarkRepository;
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
public class MarkService {

    private final MarkRepository markRepository;

    @Transactional(readOnly = true)
    public List<Mark> getAll() {
        Long schoolId = getSchoolId();
        return markRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Mark> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return markRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Mark> getById(Long id) {
        Long schoolId = getSchoolId();
        return markRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "mark", allEntries = true)
    public Mark create(Mark entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return markRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "mark", allEntries = true)
    public Mark update(Long id, Mark entity) {
        Mark existing = markRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Mark", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return markRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "mark", allEntries = true)
    public void delete(Long id) {
        Mark entity = markRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Mark", "id", id));
        entity.setIsActive("no");
        markRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "mark", key = "#schoolId")
    public long count() {
        return markRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
