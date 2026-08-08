package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ItemSupplier;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ItemSupplierRepository;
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
public class ItemSupplierService {

    private final ItemSupplierRepository itemSupplierRepository;

    @Transactional(readOnly = true)
    public List<ItemSupplier> getAll() {
        Long schoolId = getSchoolId();
        return itemSupplierRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<ItemSupplier> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return itemSupplierRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<ItemSupplier> getById(Long id) {
        Long schoolId = getSchoolId();
        return itemSupplierRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "itemSupplier", allEntries = true)
    public ItemSupplier create(ItemSupplier entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return itemSupplierRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "itemSupplier", allEntries = true)
    public ItemSupplier update(Long id, ItemSupplier entity) {
        ItemSupplier existing = itemSupplierRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ItemSupplier", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return itemSupplierRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "itemSupplier", allEntries = true)
    public void delete(Long id) {
        ItemSupplier entity = itemSupplierRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ItemSupplier", "id", id));
        entity.setIsActive("no");
        itemSupplierRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "itemSupplier", key = "#schoolId")
    public long count() {
        return itemSupplierRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
