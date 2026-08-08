package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.StaffAttendance;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.StaffAttendanceRepository;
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
public class StaffAttendanceService {

    private final StaffAttendanceRepository staffAttendanceRepository;

    @Transactional(readOnly = true)
    public List<StaffAttendance> getAll() {
        Long schoolId = getSchoolId();
        return staffAttendanceRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<StaffAttendance> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return staffAttendanceRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<StaffAttendance> getById(Long id) {
        Long schoolId = getSchoolId();
        return staffAttendanceRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "staffAttendance", allEntries = true)
    public StaffAttendance create(StaffAttendance entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return staffAttendanceRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "staffAttendance", allEntries = true)
    public StaffAttendance update(Long id, StaffAttendance entity) {
        StaffAttendance existing = staffAttendanceRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("StaffAttendance", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return staffAttendanceRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "staffAttendance", allEntries = true)
    public void delete(Long id) {
        StaffAttendance entity = staffAttendanceRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("StaffAttendance", "id", id));
        entity.setIsActive("no");
        staffAttendanceRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "staffAttendance", key = "#schoolId")
    public long count() {
        return staffAttendanceRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
