package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.SubjectTimetable;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.SubjectTimetableRepository;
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
public class SubjectTimetableService {

    private final SubjectTimetableRepository subjectTimetableRepository;

    @Transactional(readOnly = true)
    public List<SubjectTimetable> getAll() {
        Long schoolId = getSchoolId();
        return subjectTimetableRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<SubjectTimetable> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return subjectTimetableRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<SubjectTimetable> getById(Long id) {
        Long schoolId = getSchoolId();
        return subjectTimetableRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "subjectTimetable", allEntries = true)
    public SubjectTimetable create(SubjectTimetable entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return subjectTimetableRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "subjectTimetable", allEntries = true)
    public SubjectTimetable update(Long id, SubjectTimetable entity) {
        SubjectTimetable existing = subjectTimetableRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("SubjectTimetable", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return subjectTimetableRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "subjectTimetable", allEntries = true)
    public void delete(Long id) {
        SubjectTimetable entity = subjectTimetableRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("SubjectTimetable", "id", id));
        entity.setIsActive("no");
        subjectTimetableRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "subjectTimetable", key = "#schoolId")
    public long count() {
        return subjectTimetableRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
