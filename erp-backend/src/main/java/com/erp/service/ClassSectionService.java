package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ClassSection;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ClassSectionRepository;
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
public class ClassSectionService {

    private final ClassSectionRepository classSectionRepository;

    @Transactional(readOnly = true)
    public List<ClassSection> getAll() {
        Long schoolId = getSchoolId();
        return classSectionRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<ClassSection> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return classSectionRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<ClassSection> getById(Long id) {
        Long schoolId = getSchoolId();
        return classSectionRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "classSection", allEntries = true)
    public ClassSection create(ClassSection entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return classSectionRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "classSection", allEntries = true)
    public ClassSection update(Long id, ClassSection entity) {
        ClassSection existing = classSectionRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ClassSection", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return classSectionRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "classSection", allEntries = true)
    public void delete(Long id) {
        ClassSection entity = classSectionRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ClassSection", "id", id));
        entity.setIsActive("no");
        classSectionRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "classSection", key = "#schoolId")
    public long count() {
        return classSectionRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
