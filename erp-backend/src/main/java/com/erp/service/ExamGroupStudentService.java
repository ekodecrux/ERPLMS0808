package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ExamGroupStudent;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ExamGroupStudentRepository;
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
public class ExamGroupStudentService {

    private final ExamGroupStudentRepository examGroupStudentRepository;

    @Transactional(readOnly = true)
    public List<ExamGroupStudent> getAll() {
        Long schoolId = getSchoolId();
        return examGroupStudentRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<ExamGroupStudent> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return examGroupStudentRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<ExamGroupStudent> getById(Long id) {
        Long schoolId = getSchoolId();
        return examGroupStudentRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "examGroupStudent", allEntries = true)
    public ExamGroupStudent create(ExamGroupStudent entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return examGroupStudentRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "examGroupStudent", allEntries = true)
    public ExamGroupStudent update(Long id, ExamGroupStudent entity) {
        ExamGroupStudent existing = examGroupStudentRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ExamGroupStudent", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return examGroupStudentRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "examGroupStudent", allEntries = true)
    public void delete(Long id) {
        ExamGroupStudent entity = examGroupStudentRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ExamGroupStudent", "id", id));
        entity.setIsActive("no");
        examGroupStudentRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "examGroupStudent", key = "#schoolId")
    public long count() {
        return examGroupStudentRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
