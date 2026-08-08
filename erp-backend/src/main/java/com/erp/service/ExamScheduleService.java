package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ExamSchedule;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ExamScheduleRepository;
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
public class ExamScheduleService {

    private final ExamScheduleRepository examScheduleRepository;

    @Transactional(readOnly = true)
    public List<ExamSchedule> getAll() {
        Long schoolId = getSchoolId();
        return examScheduleRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<ExamSchedule> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return examScheduleRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<ExamSchedule> getById(Long id) {
        Long schoolId = getSchoolId();
        return examScheduleRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "examSchedule", allEntries = true)
    public ExamSchedule create(ExamSchedule entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return examScheduleRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "examSchedule", allEntries = true)
    public ExamSchedule update(Long id, ExamSchedule entity) {
        ExamSchedule existing = examScheduleRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ExamSchedule", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return examScheduleRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "examSchedule", allEntries = true)
    public void delete(Long id) {
        ExamSchedule entity = examScheduleRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ExamSchedule", "id", id));
        entity.setIsActive("no");
        examScheduleRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "examSchedule", key = "#schoolId")
    public long count() {
        return examScheduleRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
