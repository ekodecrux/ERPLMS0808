package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.HouseList;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.HouseListRepository;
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
public class HouseListService {

    private final HouseListRepository houseListRepository;

    @Transactional(readOnly = true)
    public List<HouseList> getAll() {
        Long schoolId = getSchoolId();
        return houseListRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<HouseList> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return houseListRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<HouseList> getById(Long id) {
        Long schoolId = getSchoolId();
        return houseListRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "houseList", allEntries = true)
    public HouseList create(HouseList entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return houseListRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "houseList", allEntries = true)
    public HouseList update(Long id, HouseList entity) {
        HouseList existing = houseListRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("HouseList", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return houseListRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "houseList", allEntries = true)
    public void delete(Long id) {
        HouseList entity = houseListRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("HouseList", "id", id));
        entity.setIsActive("no");
        houseListRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "houseList", key = "#schoolId")
    public long count() {
        return houseListRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
