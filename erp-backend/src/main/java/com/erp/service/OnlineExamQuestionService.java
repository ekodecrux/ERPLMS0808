package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.OnlineExamQuestion;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.OnlineExamQuestionRepository;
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
public class OnlineExamQuestionService {

    private final OnlineExamQuestionRepository onlineExamQuestionRepository;

    @Transactional(readOnly = true)
    public List<OnlineExamQuestion> getAll() {
        Long schoolId = getSchoolId();
        return onlineExamQuestionRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<OnlineExamQuestion> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return onlineExamQuestionRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<OnlineExamQuestion> getById(Long id) {
        Long schoolId = getSchoolId();
        return onlineExamQuestionRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "onlineExamQuestion", allEntries = true)
    public OnlineExamQuestion create(OnlineExamQuestion entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return onlineExamQuestionRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "onlineExamQuestion", allEntries = true)
    public OnlineExamQuestion update(Long id, OnlineExamQuestion entity) {
        OnlineExamQuestion existing = onlineExamQuestionRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("OnlineExamQuestion", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return onlineExamQuestionRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "onlineExamQuestion", allEntries = true)
    public void delete(Long id) {
        OnlineExamQuestion entity = onlineExamQuestionRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("OnlineExamQuestion", "id", id));
        entity.setIsActive("no");
        onlineExamQuestionRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "onlineExamQuestion", key = "#schoolId")
    public long count() {
        return onlineExamQuestionRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
