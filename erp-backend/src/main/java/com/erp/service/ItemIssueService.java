package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ItemIssue;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ItemIssueRepository;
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
public class ItemIssueService {

    private final ItemIssueRepository itemIssueRepository;

    @Transactional(readOnly = true)
    public List<ItemIssue> getAll() {
        Long schoolId = getSchoolId();
        return itemIssueRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<ItemIssue> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return itemIssueRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<ItemIssue> getById(Long id) {
        Long schoolId = getSchoolId();
        return itemIssueRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "itemIssue", allEntries = true)
    public ItemIssue create(ItemIssue entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return itemIssueRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "itemIssue", allEntries = true)
    public ItemIssue update(Long id, ItemIssue entity) {
        ItemIssue existing = itemIssueRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ItemIssue", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return itemIssueRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "itemIssue", allEntries = true)
    public void delete(Long id) {
        ItemIssue entity = itemIssueRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ItemIssue", "id", id));
        entity.setIsActive("no");
        itemIssueRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "itemIssue", key = "#schoolId")
    public long count() {
        return itemIssueRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
