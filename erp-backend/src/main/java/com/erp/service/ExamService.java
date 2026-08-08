package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Exam;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ExamRepository;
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
public class ExamService {

    private final ExamRepository examRepository;

    @Transactional(readOnly = true)
    public List<Exam> getAll() {
        Long schoolId = getSchoolId();
        return examRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Exam> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return examRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Exam> getById(Long id) {
        Long schoolId = getSchoolId();
        return examRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "exam", allEntries = true)
    public Exam create(Exam entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return examRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "exam", allEntries = true)
    public Exam update(Long id, Exam entity) {
        Exam existing = examRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Exam", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return examRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "exam", allEntries = true)
    public void delete(Long id) {
        Exam entity = examRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Exam", "id", id));
        entity.setIsActive("no");
        examRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "exam", key = "#schoolId")
    public long count() {
        return examRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
