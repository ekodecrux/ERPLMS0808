package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Category;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.CategoryRepository;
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
public class CategoryService {

    private final CategoryRepository categoryRepository;

    @Transactional(readOnly = true)
    public List<Category> getAll() {
        Long schoolId = getSchoolId();
        return categoryRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Category> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return categoryRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Category> getById(Long id) {
        Long schoolId = getSchoolId();
        return categoryRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "category", allEntries = true)
    public Category create(Category entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return categoryRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "category", allEntries = true)
    public Category update(Long id, Category entity) {
        Category existing = categoryRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Category", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return categoryRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "category", allEntries = true)
    public void delete(Long id) {
        Category entity = categoryRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Category", "id", id));
        entity.setIsActive("no");
        categoryRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "category", key = "#schoolId")
    public long count() {
        return categoryRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
