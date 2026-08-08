package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.LeaveType;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.LeaveTypeRepository;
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
public class LeaveTypeService {

    private final LeaveTypeRepository leaveTypeRepository;

    @Transactional(readOnly = true)
    public List<LeaveType> getAll() {
        Long schoolId = getSchoolId();
        return leaveTypeRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<LeaveType> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return leaveTypeRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<LeaveType> getById(Long id) {
        Long schoolId = getSchoolId();
        return leaveTypeRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "leaveType", allEntries = true)
    public LeaveType create(LeaveType entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return leaveTypeRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "leaveType", allEntries = true)
    public LeaveType update(Long id, LeaveType entity) {
        LeaveType existing = leaveTypeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("LeaveType", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return leaveTypeRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "leaveType", allEntries = true)
    public void delete(Long id) {
        LeaveType entity = leaveTypeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("LeaveType", "id", id));
        entity.setIsActive("no");
        leaveTypeRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "leaveType", key = "#schoolId")
    public long count() {
        return leaveTypeRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
