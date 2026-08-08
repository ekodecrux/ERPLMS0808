package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ExamStudent;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ExamStudentRepository;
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
public class ExamStudentService {

    private final ExamStudentRepository examStudentRepository;

    @Transactional(readOnly = true)
    public List<ExamStudent> getAll() {
        Long schoolId = getSchoolId();
        return examStudentRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<ExamStudent> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return examStudentRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<ExamStudent> getById(Long id) {
        Long schoolId = getSchoolId();
        return examStudentRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "examStudent", allEntries = true)
    public ExamStudent create(ExamStudent entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return examStudentRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "examStudent", allEntries = true)
    public ExamStudent update(Long id, ExamStudent entity) {
        ExamStudent existing = examStudentRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ExamStudent", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return examStudentRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "examStudent", allEntries = true)
    public void delete(Long id) {
        ExamStudent entity = examStudentRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ExamStudent", "id", id));
        entity.setIsActive("no");
        examStudentRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "examStudent", key = "#schoolId")
    public long count() {
        return examStudentRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
