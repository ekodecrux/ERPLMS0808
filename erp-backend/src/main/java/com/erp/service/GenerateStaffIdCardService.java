package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.GenerateStaffIdCard;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.GenerateStaffIdCardRepository;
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
public class GenerateStaffIdCardService {

    private final GenerateStaffIdCardRepository generateStaffIdCardRepository;

    @Transactional(readOnly = true)
    public List<GenerateStaffIdCard> getAll() {
        Long schoolId = getSchoolId();
        return generateStaffIdCardRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<GenerateStaffIdCard> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return generateStaffIdCardRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<GenerateStaffIdCard> getById(Long id) {
        Long schoolId = getSchoolId();
        return generateStaffIdCardRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "generateStaffIdCard", allEntries = true)
    public GenerateStaffIdCard create(GenerateStaffIdCard entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return generateStaffIdCardRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "generateStaffIdCard", allEntries = true)
    public GenerateStaffIdCard update(Long id, GenerateStaffIdCard entity) {
        GenerateStaffIdCard existing = generateStaffIdCardRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("GenerateStaffIdCard", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return generateStaffIdCardRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "generateStaffIdCard", allEntries = true)
    public void delete(Long id) {
        GenerateStaffIdCard entity = generateStaffIdCardRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("GenerateStaffIdCard", "id", id));
        entity.setIsActive("no");
        generateStaffIdCardRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "generateStaffIdCard", key = "#schoolId")
    public long count() {
        return generateStaffIdCardRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
