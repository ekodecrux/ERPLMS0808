package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Book;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.BookRepository;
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
public class BookService {

    private final BookRepository bookRepository;

    @Transactional(readOnly = true)
    public List<Book> getAll() {
        Long schoolId = getSchoolId();
        return bookRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Book> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return bookRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Book> getById(Long id) {
        Long schoolId = getSchoolId();
        return bookRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "book", allEntries = true)
    public Book create(Book entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return bookRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "book", allEntries = true)
    public Book update(Long id, Book entity) {
        Book existing = bookRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Book", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return bookRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "book", allEntries = true)
    public void delete(Long id) {
        Book entity = bookRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Book", "id", id));
        entity.setIsActive("no");
        bookRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "book", key = "#schoolId")
    public long count() {
        return bookRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
