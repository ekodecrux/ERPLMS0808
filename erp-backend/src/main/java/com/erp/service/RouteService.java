package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Route;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.RouteRepository;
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
public class RouteService {

    private final RouteRepository routeRepository;

    @Transactional(readOnly = true)
    public List<Route> getAll() {
        Long schoolId = getSchoolId();
        return routeRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Route> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return routeRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Route> getById(Long id) {
        Long schoolId = getSchoolId();
        return routeRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "route", allEntries = true)
    public Route create(Route entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return routeRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "route", allEntries = true)
    public Route update(Long id, Route entity) {
        Route existing = routeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Route", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return routeRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "route", allEntries = true)
    public void delete(Long id) {
        Route entity = routeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Route", "id", id));
        entity.setIsActive("no");
        routeRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "route", key = "#schoolId")
    public long count() {
        return routeRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
