package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.GMeetHistory;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.GMeetHistoryRepository;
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
public class GMeetHistoryService {

    private final GMeetHistoryRepository gMeetHistoryRepository;

    @Transactional(readOnly = true)
    public List<GMeetHistory> getAll() {
        Long schoolId = getSchoolId();
        return gMeetHistoryRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<GMeetHistory> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return gMeetHistoryRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<GMeetHistory> getById(Long id) {
        Long schoolId = getSchoolId();
        return gMeetHistoryRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "gMeetHistory", allEntries = true)
    public GMeetHistory create(GMeetHistory entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return gMeetHistoryRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "gMeetHistory", allEntries = true)
    public GMeetHistory update(Long id, GMeetHistory entity) {
        GMeetHistory existing = gMeetHistoryRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("GMeetHistory", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return gMeetHistoryRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "gMeetHistory", allEntries = true)
    public void delete(Long id) {
        GMeetHistory entity = gMeetHistoryRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("GMeetHistory", "id", id));
        entity.setIsActive("no");
        gMeetHistoryRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "gMeetHistory", key = "#schoolId")
    public long count() {
        return gMeetHistoryRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
