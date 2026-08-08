package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.LessonPlan;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.LessonPlanRepository;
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
public class LessonPlanService {

    private final LessonPlanRepository lessonPlanRepository;

    @Transactional(readOnly = true)
    public List<LessonPlan> getAll() {
        Long schoolId = getSchoolId();
        return lessonPlanRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<LessonPlan> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return lessonPlanRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<LessonPlan> getById(Long id) {
        Long schoolId = getSchoolId();
        return lessonPlanRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "lessonPlan", allEntries = true)
    public LessonPlan create(LessonPlan entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return lessonPlanRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "lessonPlan", allEntries = true)
    public LessonPlan update(Long id, LessonPlan entity) {
        LessonPlan existing = lessonPlanRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("LessonPlan", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return lessonPlanRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "lessonPlan", allEntries = true)
    public void delete(Long id) {
        LessonPlan entity = lessonPlanRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("LessonPlan", "id", id));
        entity.setIsActive("no");
        lessonPlanRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "lessonPlan", key = "#schoolId")
    public long count() {
        return lessonPlanRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
