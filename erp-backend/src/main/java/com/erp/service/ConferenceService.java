package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Conference;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ConferenceRepository;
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
public class ConferenceService {

    private final ConferenceRepository conferenceRepository;

    @Transactional(readOnly = true)
    public List<Conference> getAll() {
        Long schoolId = getSchoolId();
        return conferenceRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Conference> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return conferenceRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Conference> getById(Long id) {
        Long schoolId = getSchoolId();
        return conferenceRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "conference", allEntries = true)
    public Conference create(Conference entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return conferenceRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "conference", allEntries = true)
    public Conference update(Long id, Conference entity) {
        Conference existing = conferenceRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Conference", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return conferenceRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "conference", allEntries = true)
    public void delete(Long id) {
        Conference entity = conferenceRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Conference", "id", id));
        entity.setIsActive("no");
        conferenceRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "conference", key = "#schoolId")
    public long count() {
        return conferenceRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
