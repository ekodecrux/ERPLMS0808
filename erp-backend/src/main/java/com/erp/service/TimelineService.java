package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Timeline;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.TimelineRepository;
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
public class TimelineService {

    private final TimelineRepository timelineRepository;

    @Transactional(readOnly = true)
    public List<Timeline> getAll() {
        Long schoolId = getSchoolId();
        return timelineRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Timeline> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return timelineRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Timeline> getById(Long id) {
        Long schoolId = getSchoolId();
        return timelineRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "timeline", allEntries = true)
    public Timeline create(Timeline entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return timelineRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "timeline", allEntries = true)
    public Timeline update(Long id, Timeline entity) {
        Timeline existing = timelineRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Timeline", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return timelineRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "timeline", allEntries = true)
    public void delete(Long id) {
        Timeline entity = timelineRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Timeline", "id", id));
        entity.setIsActive("no");
        timelineRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "timeline", key = "#schoolId")
    public long count() {
        return timelineRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
