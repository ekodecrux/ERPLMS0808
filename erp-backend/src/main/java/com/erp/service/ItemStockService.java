package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ItemStock;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ItemStockRepository;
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
public class ItemStockService {

    private final ItemStockRepository itemStockRepository;

    @Transactional(readOnly = true)
    public List<ItemStock> getAll() {
        Long schoolId = getSchoolId();
        return itemStockRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<ItemStock> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return itemStockRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<ItemStock> getById(Long id) {
        Long schoolId = getSchoolId();
        return itemStockRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "itemStock", allEntries = true)
    public ItemStock create(ItemStock entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return itemStockRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "itemStock", allEntries = true)
    public ItemStock update(Long id, ItemStock entity) {
        ItemStock existing = itemStockRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ItemStock", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return itemStockRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "itemStock", allEntries = true)
    public void delete(Long id) {
        ItemStock entity = itemStockRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ItemStock", "id", id));
        entity.setIsActive("no");
        itemStockRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "itemStock", key = "#schoolId")
    public long count() {
        return itemStockRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
