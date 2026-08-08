package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Timetable;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.TimetableRepository;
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
public class TimetableService {

    private final TimetableRepository timetableRepository;

    @Transactional(readOnly = true)
    public List<Timetable> getAll() {
        Long schoolId = getSchoolId();
        return timetableRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Timetable> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return timetableRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Timetable> getById(Long id) {
        Long schoolId = getSchoolId();
        return timetableRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "timetable", allEntries = true)
    public Timetable create(Timetable entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return timetableRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "timetable", allEntries = true)
    public Timetable update(Long id, Timetable entity) {
        Timetable existing = timetableRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Timetable", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return timetableRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "timetable", allEntries = true)
    public void delete(Long id) {
        Timetable entity = timetableRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Timetable", "id", id));
        entity.setIsActive("no");
        timetableRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "timetable", key = "#schoolId")
    public long count() {
        return timetableRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
