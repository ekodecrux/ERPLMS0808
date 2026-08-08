package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.SchoolHouse;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.SchoolHouseRepository;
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
public class SchoolHouseService {

    private final SchoolHouseRepository schoolHouseRepository;

    @Transactional(readOnly = true)
    public List<SchoolHouse> getAll() {
        Long schoolId = getSchoolId();
        return schoolHouseRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<SchoolHouse> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return schoolHouseRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<SchoolHouse> getById(Long id) {
        Long schoolId = getSchoolId();
        return schoolHouseRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "schoolHouse", allEntries = true)
    public SchoolHouse create(SchoolHouse entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return schoolHouseRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "schoolHouse", allEntries = true)
    public SchoolHouse update(Long id, SchoolHouse entity) {
        SchoolHouse existing = schoolHouseRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("SchoolHouse", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return schoolHouseRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "schoolHouse", allEntries = true)
    public void delete(Long id) {
        SchoolHouse entity = schoolHouseRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("SchoolHouse", "id", id));
        entity.setIsActive("no");
        schoolHouseRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "schoolHouse", key = "#schoolId")
    public long count() {
        return schoolHouseRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
