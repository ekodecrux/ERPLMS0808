package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ItemCategory;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ItemCategoryRepository;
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
public class ItemCategoryService {

    private final ItemCategoryRepository itemCategoryRepository;

    @Transactional(readOnly = true)
    public List<ItemCategory> getAll() {
        Long schoolId = getSchoolId();
        return itemCategoryRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<ItemCategory> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return itemCategoryRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<ItemCategory> getById(Long id) {
        Long schoolId = getSchoolId();
        return itemCategoryRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "itemCategory", allEntries = true)
    public ItemCategory create(ItemCategory entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return itemCategoryRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "itemCategory", allEntries = true)
    public ItemCategory update(Long id, ItemCategory entity) {
        ItemCategory existing = itemCategoryRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ItemCategory", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return itemCategoryRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "itemCategory", allEntries = true)
    public void delete(Long id) {
        ItemCategory entity = itemCategoryRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ItemCategory", "id", id));
        entity.setIsActive("no");
        itemCategoryRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "itemCategory", key = "#schoolId")
    public long count() {
        return itemCategoryRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
