package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Complaint;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ComplaintRepository;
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
public class ComplaintService {

    private final ComplaintRepository complaintRepository;

    @Transactional(readOnly = true)
    public List<Complaint> getAll() {
        Long schoolId = getSchoolId();
        return complaintRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Complaint> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return complaintRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Complaint> getById(Long id) {
        Long schoolId = getSchoolId();
        return complaintRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "complaint", allEntries = true)
    public Complaint create(Complaint entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return complaintRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "complaint", allEntries = true)
    public Complaint update(Long id, Complaint entity) {
        Complaint existing = complaintRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Complaint", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return complaintRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "complaint", allEntries = true)
    public void delete(Long id) {
        Complaint entity = complaintRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Complaint", "id", id));
        entity.setIsActive("no");
        complaintRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "complaint", key = "#schoolId")
    public long count() {
        return complaintRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
