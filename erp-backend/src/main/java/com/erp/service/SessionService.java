package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Session;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.SessionRepository;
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
public class SessionService {

    private final SessionRepository sessionRepository;

    @Transactional(readOnly = true)
    public List<Session> getAll() {
        Long schoolId = getSchoolId();
        return sessionRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Session> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return sessionRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Session> getById(Long id) {
        Long schoolId = getSchoolId();
        return sessionRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "session", allEntries = true)
    public Session create(Session entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return sessionRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "session", allEntries = true)
    public Session update(Long id, Session entity) {
        Session existing = sessionRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Session", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return sessionRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "session", allEntries = true)
    public void delete(Long id) {
        Session entity = sessionRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Session", "id", id));
        entity.setIsActive("no");
        sessionRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "session", key = "#schoolId")
    public long count() {
        return sessionRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
