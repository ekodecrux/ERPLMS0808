package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Content;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ContentRepository;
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
public class ContentService {

    private final ContentRepository contentRepository;

    @Transactional(readOnly = true)
    public List<Content> getAll() {
        Long schoolId = getSchoolId();
        return contentRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Content> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return contentRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Content> getById(Long id) {
        Long schoolId = getSchoolId();
        return contentRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "content", allEntries = true)
    public Content create(Content entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return contentRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "content", allEntries = true)
    public Content update(Long id, Content entity) {
        Content existing = contentRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Content", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return contentRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "content", allEntries = true)
    public void delete(Long id) {
        Content entity = contentRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Content", "id", id));
        entity.setIsActive("no");
        contentRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "content", key = "#schoolId")
    public long count() {
        return contentRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
