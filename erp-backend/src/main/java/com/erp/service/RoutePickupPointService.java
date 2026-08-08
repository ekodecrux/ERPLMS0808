package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.RoutePickupPoint;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.RoutePickupPointRepository;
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
public class RoutePickupPointService {

    private final RoutePickupPointRepository routePickupPointRepository;

    @Transactional(readOnly = true)
    public List<RoutePickupPoint> getAll() {
        Long schoolId = getSchoolId();
        return routePickupPointRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<RoutePickupPoint> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return routePickupPointRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<RoutePickupPoint> getById(Long id) {
        Long schoolId = getSchoolId();
        return routePickupPointRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "routePickupPoint", allEntries = true)
    public RoutePickupPoint create(RoutePickupPoint entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return routePickupPointRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "routePickupPoint", allEntries = true)
    public RoutePickupPoint update(Long id, RoutePickupPoint entity) {
        RoutePickupPoint existing = routePickupPointRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("RoutePickupPoint", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return routePickupPointRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "routePickupPoint", allEntries = true)
    public void delete(Long id) {
        RoutePickupPoint entity = routePickupPointRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("RoutePickupPoint", "id", id));
        entity.setIsActive("no");
        routePickupPointRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "routePickupPoint", key = "#schoolId")
    public long count() {
        return routePickupPointRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
