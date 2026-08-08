package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ExamSubject;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ExamSubjectRepository;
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
public class ExamSubjectService {

    private final ExamSubjectRepository examSubjectRepository;

    @Transactional(readOnly = true)
    public List<ExamSubject> getAll() {
        Long schoolId = getSchoolId();
        return examSubjectRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<ExamSubject> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return examSubjectRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<ExamSubject> getById(Long id) {
        Long schoolId = getSchoolId();
        return examSubjectRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "examSubject", allEntries = true)
    public ExamSubject create(ExamSubject entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return examSubjectRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "examSubject", allEntries = true)
    public ExamSubject update(Long id, ExamSubject entity) {
        ExamSubject existing = examSubjectRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ExamSubject", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return examSubjectRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "examSubject", allEntries = true)
    public void delete(Long id) {
        ExamSubject entity = examSubjectRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ExamSubject", "id", id));
        entity.setIsActive("no");
        examSubjectRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "examSubject", key = "#schoolId")
    public long count() {
        return examSubjectRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
