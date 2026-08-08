package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.LibraryManagement;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.LibraryManagementRepository;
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
public class LibraryManagementService {

    private final LibraryManagementRepository libraryManagementRepository;

    @Transactional(readOnly = true)
    public List<LibraryManagement> getAll() {
        Long schoolId = getSchoolId();
        return libraryManagementRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<LibraryManagement> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return libraryManagementRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<LibraryManagement> getById(Long id) {
        Long schoolId = getSchoolId();
        return libraryManagementRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "libraryManagement", allEntries = true)
    public LibraryManagement create(LibraryManagement entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return libraryManagementRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "libraryManagement", allEntries = true)
    public LibraryManagement update(Long id, LibraryManagement entity) {
        LibraryManagement existing = libraryManagementRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("LibraryManagement", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return libraryManagementRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "libraryManagement", allEntries = true)
    public void delete(Long id) {
        LibraryManagement entity = libraryManagementRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("LibraryManagement", "id", id));
        entity.setIsActive("no");
        libraryManagementRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "libraryManagement", key = "#schoolId")
    public long count() {
        return libraryManagementRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
