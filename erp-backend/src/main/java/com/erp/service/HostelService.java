package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Hostel;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.HostelRepository;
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
public class HostelService {

    private final HostelRepository hostelRepository;

    @Transactional(readOnly = true)
    public List<Hostel> getAll() {
        Long schoolId = getSchoolId();
        return hostelRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Hostel> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return hostelRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Hostel> getById(Long id) {
        Long schoolId = getSchoolId();
        return hostelRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "hostel", allEntries = true)
    public Hostel create(Hostel entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return hostelRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "hostel", allEntries = true)
    public Hostel update(Long id, Hostel entity) {
        Hostel existing = hostelRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Hostel", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return hostelRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "hostel", allEntries = true)
    public void delete(Long id) {
        Hostel entity = hostelRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Hostel", "id", id));
        entity.setIsActive("no");
        hostelRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "hostel", key = "#schoolId")
    public long count() {
        return hostelRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
