package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.IClockTransaction;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.IClockTransactionRepository;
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
public class IClockTransactionService {

    private final IClockTransactionRepository iClockTransactionRepository;

    @Transactional(readOnly = true)
    public List<IClockTransaction> getAll() {
        Long schoolId = getSchoolId();
        return iClockTransactionRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<IClockTransaction> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return iClockTransactionRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<IClockTransaction> getById(Long id) {
        Long schoolId = getSchoolId();
        return iClockTransactionRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "iClockTransaction", allEntries = true)
    public IClockTransaction create(IClockTransaction entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return iClockTransactionRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "iClockTransaction", allEntries = true)
    public IClockTransaction update(Long id, IClockTransaction entity) {
        IClockTransaction existing = iClockTransactionRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("IClockTransaction", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return iClockTransactionRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "iClockTransaction", allEntries = true)
    public void delete(Long id) {
        IClockTransaction entity = iClockTransactionRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("IClockTransaction", "id", id));
        entity.setIsActive("no");
        iClockTransactionRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "iClockTransaction", key = "#schoolId")
    public long count() {
        return iClockTransactionRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
