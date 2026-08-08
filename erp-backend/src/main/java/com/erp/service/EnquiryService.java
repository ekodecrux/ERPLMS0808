package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Enquiry;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.EnquiryRepository;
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
public class EnquiryService {

    private final EnquiryRepository enquiryRepository;

    @Transactional(readOnly = true)
    public List<Enquiry> getAll() {
        Long schoolId = getSchoolId();
        return enquiryRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Enquiry> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return enquiryRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Enquiry> getById(Long id) {
        Long schoolId = getSchoolId();
        return enquiryRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "enquiry", allEntries = true)
    public Enquiry create(Enquiry entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return enquiryRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "enquiry", allEntries = true)
    public Enquiry update(Long id, Enquiry entity) {
        Enquiry existing = enquiryRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Enquiry", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return enquiryRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "enquiry", allEntries = true)
    public void delete(Long id) {
        Enquiry entity = enquiryRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Enquiry", "id", id));
        entity.setIsActive("no");
        enquiryRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "enquiry", key = "#schoolId")
    public long count() {
        return enquiryRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
