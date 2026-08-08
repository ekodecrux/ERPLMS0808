package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.VehicleRoute;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.VehicleRouteRepository;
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
public class VehicleRouteService {

    private final VehicleRouteRepository vehicleRouteRepository;

    @Transactional(readOnly = true)
    public List<VehicleRoute> getAll() {
        Long schoolId = getSchoolId();
        return vehicleRouteRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<VehicleRoute> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return vehicleRouteRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<VehicleRoute> getById(Long id) {
        Long schoolId = getSchoolId();
        return vehicleRouteRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "vehicleRoute", allEntries = true)
    public VehicleRoute create(VehicleRoute entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return vehicleRouteRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "vehicleRoute", allEntries = true)
    public VehicleRoute update(Long id, VehicleRoute entity) {
        VehicleRoute existing = vehicleRouteRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("VehicleRoute", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return vehicleRouteRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "vehicleRoute", allEntries = true)
    public void delete(Long id) {
        VehicleRoute entity = vehicleRouteRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("VehicleRoute", "id", id));
        entity.setIsActive("no");
        vehicleRouteRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "vehicleRoute", key = "#schoolId")
    public long count() {
        return vehicleRouteRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
