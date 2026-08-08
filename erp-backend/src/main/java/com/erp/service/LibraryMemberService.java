package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.LibraryMember;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.LibraryMemberRepository;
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
public class LibraryMemberService {

    private final LibraryMemberRepository libraryMemberRepository;

    @Transactional(readOnly = true)
    public List<LibraryMember> getAll() {
        Long schoolId = getSchoolId();
        return libraryMemberRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<LibraryMember> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return libraryMemberRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<LibraryMember> getById(Long id) {
        Long schoolId = getSchoolId();
        return libraryMemberRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "libraryMember", allEntries = true)
    public LibraryMember create(LibraryMember entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return libraryMemberRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "libraryMember", allEntries = true)
    public LibraryMember update(Long id, LibraryMember entity) {
        LibraryMember existing = libraryMemberRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("LibraryMember", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return libraryMemberRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "libraryMember", allEntries = true)
    public void delete(Long id) {
        LibraryMember entity = libraryMemberRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("LibraryMember", "id", id));
        entity.setIsActive("no");
        libraryMemberRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "libraryMember", key = "#schoolId")
    public long count() {
        return libraryMemberRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
