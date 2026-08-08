package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.IpRestriction;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.IpRestrictionRepository;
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
public class IpRestrictionService {

    private final IpRestrictionRepository ipRestrictionRepository;

    @Transactional(readOnly = true)
    public List<IpRestriction> getAll() {
        Long schoolId = getSchoolId();
        return ipRestrictionRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<IpRestriction> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return ipRestrictionRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<IpRestriction> getById(Long id) {
        Long schoolId = getSchoolId();
        return ipRestrictionRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "ipRestriction", allEntries = true)
    public IpRestriction create(IpRestriction entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return ipRestrictionRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "ipRestriction", allEntries = true)
    public IpRestriction update(Long id, IpRestriction entity) {
        IpRestriction existing = ipRestrictionRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("IpRestriction", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return ipRestrictionRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "ipRestriction", allEntries = true)
    public void delete(Long id) {
        IpRestriction entity = ipRestrictionRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("IpRestriction", "id", id));
        entity.setIsActive("no");
        ipRestrictionRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "ipRestriction", key = "#schoolId")
    public long count() {
        return ipRestrictionRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
