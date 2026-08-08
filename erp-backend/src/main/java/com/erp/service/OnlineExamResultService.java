package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.OnlineExamResult;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.OnlineExamResultRepository;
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
public class OnlineExamResultService {

    private final OnlineExamResultRepository onlineExamResultRepository;

    @Transactional(readOnly = true)
    public List<OnlineExamResult> getAll() {
        Long schoolId = getSchoolId();
        return onlineExamResultRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<OnlineExamResult> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return onlineExamResultRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<OnlineExamResult> getById(Long id) {
        Long schoolId = getSchoolId();
        return onlineExamResultRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "onlineExamResult", allEntries = true)
    public OnlineExamResult create(OnlineExamResult entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return onlineExamResultRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "onlineExamResult", allEntries = true)
    public OnlineExamResult update(Long id, OnlineExamResult entity) {
        OnlineExamResult existing = onlineExamResultRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("OnlineExamResult", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return onlineExamResultRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "onlineExamResult", allEntries = true)
    public void delete(Long id) {
        OnlineExamResult entity = onlineExamResultRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("OnlineExamResult", "id", id));
        entity.setIsActive("no");
        onlineExamResultRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "onlineExamResult", key = "#schoolId")
    public long count() {
        return onlineExamResultRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
