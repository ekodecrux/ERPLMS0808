package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Vehicle;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.VehicleRepository;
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
public class VehicleService {

    private final VehicleRepository vehicleRepository;

    @Transactional(readOnly = true)
    public List<Vehicle> getAll() {
        Long schoolId = getSchoolId();
        return vehicleRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Vehicle> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return vehicleRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Vehicle> getById(Long id) {
        Long schoolId = getSchoolId();
        return vehicleRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "vehicle", allEntries = true)
    public Vehicle create(Vehicle entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return vehicleRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "vehicle", allEntries = true)
    public Vehicle update(Long id, Vehicle entity) {
        Vehicle existing = vehicleRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Vehicle", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return vehicleRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "vehicle", allEntries = true)
    public void delete(Long id) {
        Vehicle entity = vehicleRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Vehicle", "id", id));
        entity.setIsActive("no");
        vehicleRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "vehicle", key = "#schoolId")
    public long count() {
        return vehicleRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
