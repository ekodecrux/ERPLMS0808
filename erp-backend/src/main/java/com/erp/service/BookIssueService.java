package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.BookIssue;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.BookIssueRepository;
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
public class BookIssueService {

    private final BookIssueRepository bookIssueRepository;

    @Transactional(readOnly = true)
    public List<BookIssue> getAll() {
        Long schoolId = getSchoolId();
        return bookIssueRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<BookIssue> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return bookIssueRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<BookIssue> getById(Long id) {
        Long schoolId = getSchoolId();
        return bookIssueRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "bookIssue", allEntries = true)
    public BookIssue create(BookIssue entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return bookIssueRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "bookIssue", allEntries = true)
    public BookIssue update(Long id, BookIssue entity) {
        BookIssue existing = bookIssueRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("BookIssue", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return bookIssueRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "bookIssue", allEntries = true)
    public void delete(Long id) {
        BookIssue entity = bookIssueRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("BookIssue", "id", id));
        entity.setIsActive("no");
        bookIssueRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "bookIssue", key = "#schoolId")
    public long count() {
        return bookIssueRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
