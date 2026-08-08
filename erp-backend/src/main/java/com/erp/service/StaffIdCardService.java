package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.StaffIdCard;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.StaffIdCardRepository;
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
public class StaffIdCardService {

    private final StaffIdCardRepository staffIdCardRepository;

    @Transactional(readOnly = true)
    public List<StaffIdCard> getAll() {
        Long schoolId = getSchoolId();
        return staffIdCardRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<StaffIdCard> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return staffIdCardRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<StaffIdCard> getById(Long id) {
        Long schoolId = getSchoolId();
        return staffIdCardRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "staffIdCard", allEntries = true)
    public StaffIdCard create(StaffIdCard entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return staffIdCardRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "staffIdCard", allEntries = true)
    public StaffIdCard update(Long id, StaffIdCard entity) {
        StaffIdCard existing = staffIdCardRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("StaffIdCard", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return staffIdCardRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "staffIdCard", allEntries = true)
    public void delete(Long id) {
        StaffIdCard entity = staffIdCardRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("StaffIdCard", "id", id));
        entity.setIsActive("no");
        staffIdCardRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "staffIdCard", key = "#schoolId")
    public long count() {
        return staffIdCardRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
