package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ItemStore;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ItemStoreRepository;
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
public class ItemStoreService {

    private final ItemStoreRepository itemStoreRepository;

    @Transactional(readOnly = true)
    public List<ItemStore> getAll() {
        Long schoolId = getSchoolId();
        return itemStoreRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<ItemStore> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return itemStoreRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<ItemStore> getById(Long id) {
        Long schoolId = getSchoolId();
        return itemStoreRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "itemStore", allEntries = true)
    public ItemStore create(ItemStore entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return itemStoreRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "itemStore", allEntries = true)
    public ItemStore update(Long id, ItemStore entity) {
        ItemStore existing = itemStoreRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ItemStore", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return itemStoreRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "itemStore", allEntries = true)
    public void delete(Long id) {
        ItemStore entity = itemStoreRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ItemStore", "id", id));
        entity.setIsActive("no");
        itemStoreRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "itemStore", key = "#schoolId")
    public long count() {
        return itemStoreRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
