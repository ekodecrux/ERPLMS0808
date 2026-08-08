package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Item;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ItemRepository;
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
public class ItemService {

    private final ItemRepository itemRepository;

    @Transactional(readOnly = true)
    public List<Item> getAll() {
        Long schoolId = getSchoolId();
        return itemRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Item> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return itemRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Item> getById(Long id) {
        Long schoolId = getSchoolId();
        return itemRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "item", allEntries = true)
    public Item create(Item entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return itemRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "item", allEntries = true)
    public Item update(Long id, Item entity) {
        Item existing = itemRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Item", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return itemRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "item", allEntries = true)
    public void delete(Long id) {
        Item entity = itemRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Item", "id", id));
        entity.setIsActive("no");
        itemRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "item", key = "#schoolId")
    public long count() {
        return itemRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
