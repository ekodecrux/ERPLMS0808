package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.AttendanceType;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.AttendanceTypeRepository;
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
public class AttendanceTypeService {

    private final AttendanceTypeRepository attendanceTypeRepository;

    @Transactional(readOnly = true)
    public List<AttendanceType> getAll() {
        Long schoolId = getSchoolId();
        return attendanceTypeRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<AttendanceType> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return attendanceTypeRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<AttendanceType> getById(Long id) {
        Long schoolId = getSchoolId();
        return attendanceTypeRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "attendanceType", allEntries = true)
    public AttendanceType create(AttendanceType entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return attendanceTypeRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "attendanceType", allEntries = true)
    public AttendanceType update(Long id, AttendanceType entity) {
        AttendanceType existing = attendanceTypeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("AttendanceType", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return attendanceTypeRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "attendanceType", allEntries = true)
    public void delete(Long id) {
        AttendanceType entity = attendanceTypeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("AttendanceType", "id", id));
        entity.setIsActive("no");
        attendanceTypeRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "attendanceType", key = "#schoolId")
    public long count() {
        return attendanceTypeRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
