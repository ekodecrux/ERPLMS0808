package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ConferenceHistory;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ConferenceHistoryRepository;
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
public class ConferenceHistoryService {

    private final ConferenceHistoryRepository conferenceHistoryRepository;

    @Transactional(readOnly = true)
    public List<ConferenceHistory> getAll() {
        Long schoolId = getSchoolId();
        return conferenceHistoryRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<ConferenceHistory> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return conferenceHistoryRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<ConferenceHistory> getById(Long id) {
        Long schoolId = getSchoolId();
        return conferenceHistoryRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "conferenceHistory", allEntries = true)
    public ConferenceHistory create(ConferenceHistory entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return conferenceHistoryRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "conferenceHistory", allEntries = true)
    public ConferenceHistory update(Long id, ConferenceHistory entity) {
        ConferenceHistory existing = conferenceHistoryRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ConferenceHistory", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return conferenceHistoryRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "conferenceHistory", allEntries = true)
    public void delete(Long id) {
        ConferenceHistory entity = conferenceHistoryRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ConferenceHistory", "id", id));
        entity.setIsActive("no");
        conferenceHistoryRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "conferenceHistory", key = "#schoolId")
    public long count() {
        return conferenceHistoryRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
