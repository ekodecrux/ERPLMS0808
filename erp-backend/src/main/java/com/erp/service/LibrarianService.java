package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Librarian;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.LibrarianRepository;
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
public class LibrarianService {

    private final LibrarianRepository librarianRepository;

    @Transactional(readOnly = true)
    public List<Librarian> getAll() {
        Long schoolId = getSchoolId();
        return librarianRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Librarian> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return librarianRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Librarian> getById(Long id) {
        Long schoolId = getSchoolId();
        return librarianRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "librarian", allEntries = true)
    public Librarian create(Librarian entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return librarianRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "librarian", allEntries = true)
    public Librarian update(Long id, Librarian entity) {
        Librarian existing = librarianRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Librarian", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return librarianRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "librarian", allEntries = true)
    public void delete(Long id) {
        Librarian entity = librarianRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Librarian", "id", id));
        entity.setIsActive("no");
        librarianRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "librarian", key = "#schoolId")
    public long count() {
        return librarianRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
