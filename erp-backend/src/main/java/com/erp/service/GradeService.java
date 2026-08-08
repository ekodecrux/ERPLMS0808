package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Grade;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.GradeRepository;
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
public class GradeService {

    private final GradeRepository gradeRepository;

    @Transactional(readOnly = true)
    public List<Grade> getAll() {
        Long schoolId = getSchoolId();
        return gradeRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Grade> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return gradeRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Grade> getById(Long id) {
        Long schoolId = getSchoolId();
        return gradeRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "grade", allEntries = true)
    public Grade create(Grade entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return gradeRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "grade", allEntries = true)
    public Grade update(Long id, Grade entity) {
        Grade existing = gradeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Grade", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return gradeRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "grade", allEntries = true)
    public void delete(Long id) {
        Grade entity = gradeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Grade", "id", id));
        entity.setIsActive("no");
        gradeRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "grade", key = "#schoolId")
    public long count() {
        return gradeRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
