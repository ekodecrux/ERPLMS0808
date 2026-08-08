package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.FeeMaster;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.FeeMasterRepository;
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
public class FeeMasterService {

    private final FeeMasterRepository feeMasterRepository;

    @Transactional(readOnly = true)
    public List<FeeMaster> getAll() {
        Long schoolId = getSchoolId();
        return feeMasterRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<FeeMaster> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return feeMasterRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<FeeMaster> getById(Long id) {
        Long schoolId = getSchoolId();
        return feeMasterRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "feeMaster", allEntries = true)
    public FeeMaster create(FeeMaster entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return feeMasterRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "feeMaster", allEntries = true)
    public FeeMaster update(Long id, FeeMaster entity) {
        FeeMaster existing = feeMasterRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("FeeMaster", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return feeMasterRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "feeMaster", allEntries = true)
    public void delete(Long id) {
        FeeMaster entity = feeMasterRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("FeeMaster", "id", id));
        entity.setIsActive("no");
        feeMasterRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "feeMaster", key = "#schoolId")
    public long count() {
        return feeMasterRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
