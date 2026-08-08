package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.LeaveRequest;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.LeaveRequestRepository;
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
public class LeaveRequestService {

    private final LeaveRequestRepository leaveRequestRepository;

    @Transactional(readOnly = true)
    public List<LeaveRequest> getAll() {
        Long schoolId = getSchoolId();
        return leaveRequestRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<LeaveRequest> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return leaveRequestRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<LeaveRequest> getById(Long id) {
        Long schoolId = getSchoolId();
        return leaveRequestRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "leaveRequest", allEntries = true)
    public LeaveRequest create(LeaveRequest entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return leaveRequestRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "leaveRequest", allEntries = true)
    public LeaveRequest update(Long id, LeaveRequest entity) {
        LeaveRequest existing = leaveRequestRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("LeaveRequest", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return leaveRequestRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "leaveRequest", allEntries = true)
    public void delete(Long id) {
        LeaveRequest entity = leaveRequestRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("LeaveRequest", "id", id));
        entity.setIsActive("no");
        leaveRequestRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "leaveRequest", key = "#schoolId")
    public long count() {
        return leaveRequestRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
