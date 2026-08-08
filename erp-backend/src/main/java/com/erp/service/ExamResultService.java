package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ExamResult;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ExamResultRepository;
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
public class ExamResultService {

    private final ExamResultRepository examResultRepository;

    @Transactional(readOnly = true)
    public List<ExamResult> getAll() {
        Long schoolId = getSchoolId();
        return examResultRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<ExamResult> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return examResultRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<ExamResult> getById(Long id) {
        Long schoolId = getSchoolId();
        return examResultRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "examResult", allEntries = true)
    public ExamResult create(ExamResult entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return examResultRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "examResult", allEntries = true)
    public ExamResult update(Long id, ExamResult entity) {
        ExamResult existing = examResultRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ExamResult", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return examResultRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "examResult", allEntries = true)
    public void delete(Long id) {
        ExamResult entity = examResultRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ExamResult", "id", id));
        entity.setIsActive("no");
        examResultRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "examResult", key = "#schoolId")
    public long count() {
        return examResultRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
