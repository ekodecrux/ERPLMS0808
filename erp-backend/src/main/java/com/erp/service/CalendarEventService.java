package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.CalendarEvent;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.CalendarEventRepository;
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
public class CalendarEventService {

    private final CalendarEventRepository calendarEventRepository;

    @Transactional(readOnly = true)
    public List<CalendarEvent> getAll() {
        Long schoolId = getSchoolId();
        return calendarEventRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<CalendarEvent> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return calendarEventRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<CalendarEvent> getById(Long id) {
        Long schoolId = getSchoolId();
        return calendarEventRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "calendarEvent", allEntries = true)
    public CalendarEvent create(CalendarEvent entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return calendarEventRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "calendarEvent", allEntries = true)
    public CalendarEvent update(Long id, CalendarEvent entity) {
        CalendarEvent existing = calendarEventRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("CalendarEvent", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return calendarEventRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "calendarEvent", allEntries = true)
    public void delete(Long id) {
        CalendarEvent entity = calendarEventRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("CalendarEvent", "id", id));
        entity.setIsActive("no");
        calendarEventRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "calendarEvent", key = "#schoolId")
    public long count() {
        return calendarEventRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
