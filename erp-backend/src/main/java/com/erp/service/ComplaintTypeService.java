package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ComplaintType;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ComplaintTypeRepository;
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
public class ComplaintTypeService {

    private final ComplaintTypeRepository complaintTypeRepository;

    @Transactional(readOnly = true)
    public List<ComplaintType> getAll() {
        Long schoolId = getSchoolId();
        return complaintTypeRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<ComplaintType> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return complaintTypeRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<ComplaintType> getById(Long id) {
        Long schoolId = getSchoolId();
        return complaintTypeRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "complaintType", allEntries = true)
    public ComplaintType create(ComplaintType entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return complaintTypeRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "complaintType", allEntries = true)
    public ComplaintType update(Long id, ComplaintType entity) {
        ComplaintType existing = complaintTypeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ComplaintType", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return complaintTypeRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "complaintType", allEntries = true)
    public void delete(Long id) {
        ComplaintType entity = complaintTypeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ComplaintType", "id", id));
        entity.setIsActive("no");
        complaintTypeRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "complaintType", key = "#schoolId")
    public long count() {
        return complaintTypeRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
