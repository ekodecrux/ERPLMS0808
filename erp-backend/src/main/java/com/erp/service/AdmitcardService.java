package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Admitcard;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.AdmitcardRepository;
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
public class AdmitcardService {

    private final AdmitcardRepository admitcardRepository;

    @Transactional(readOnly = true)
    public List<Admitcard> getAll() {
        Long schoolId = getSchoolId();
        return admitcardRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Admitcard> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return admitcardRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Admitcard> getById(Long id) {
        Long schoolId = getSchoolId();
        return admitcardRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "admitcard", allEntries = true)
    public Admitcard create(Admitcard entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return admitcardRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "admitcard", allEntries = true)
    public Admitcard update(Long id, Admitcard entity) {
        Admitcard existing = admitcardRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Admitcard", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return admitcardRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "admitcard", allEntries = true)
    public void delete(Long id) {
        Admitcard entity = admitcardRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Admitcard", "id", id));
        entity.setIsActive("no");
        admitcardRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "admitcard", key = "#schoolId")
    public long count() {
        return admitcardRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
