package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.OnlineExam;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.OnlineExamRepository;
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
public class OnlineExamService {

    private final OnlineExamRepository onlineExamRepository;

    @Transactional(readOnly = true)
    public List<OnlineExam> getAll() {
        Long schoolId = getSchoolId();
        return onlineExamRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<OnlineExam> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return onlineExamRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<OnlineExam> getById(Long id) {
        Long schoolId = getSchoolId();
        return onlineExamRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "onlineExam", allEntries = true)
    public OnlineExam create(OnlineExam entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return onlineExamRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "onlineExam", allEntries = true)
    public OnlineExam update(Long id, OnlineExam entity) {
        OnlineExam existing = onlineExamRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("OnlineExam", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return onlineExamRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "onlineExam", allEntries = true)
    public void delete(Long id) {
        OnlineExam entity = onlineExamRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("OnlineExam", "id", id));
        entity.setIsActive("no");
        onlineExamRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "onlineExam", key = "#schoolId")
    public long count() {
        return onlineExamRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
