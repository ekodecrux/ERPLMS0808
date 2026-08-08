package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.PickupPoint;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.PickupPointRepository;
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
public class PickupPointService {

    private final PickupPointRepository pickupPointRepository;

    @Transactional(readOnly = true)
    public List<PickupPoint> getAll() {
        Long schoolId = getSchoolId();
        return pickupPointRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<PickupPoint> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return pickupPointRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<PickupPoint> getById(Long id) {
        Long schoolId = getSchoolId();
        return pickupPointRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "pickupPoint", allEntries = true)
    public PickupPoint create(PickupPoint entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return pickupPointRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "pickupPoint", allEntries = true)
    public PickupPoint update(Long id, PickupPoint entity) {
        PickupPoint existing = pickupPointRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("PickupPoint", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return pickupPointRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "pickupPoint", allEntries = true)
    public void delete(Long id) {
        PickupPoint entity = pickupPointRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("PickupPoint", "id", id));
        entity.setIsActive("no");
        pickupPointRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "pickupPoint", key = "#schoolId")
    public long count() {
        return pickupPointRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
