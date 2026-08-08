package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.BatchSubject;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.BatchSubjectRepository;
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
public class BatchSubjectService {

    private final BatchSubjectRepository batchSubjectRepository;

    @Transactional(readOnly = true)
    public List<BatchSubject> getAll() {
        Long schoolId = getSchoolId();
        return batchSubjectRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<BatchSubject> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return batchSubjectRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<BatchSubject> getById(Long id) {
        Long schoolId = getSchoolId();
        return batchSubjectRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "batchSubject", allEntries = true)
    public BatchSubject create(BatchSubject entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return batchSubjectRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "batchSubject", allEntries = true)
    public BatchSubject update(Long id, BatchSubject entity) {
        BatchSubject existing = batchSubjectRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("BatchSubject", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return batchSubjectRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "batchSubject", allEntries = true)
    public void delete(Long id) {
        BatchSubject entity = batchSubjectRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("BatchSubject", "id", id));
        entity.setIsActive("no");
        batchSubjectRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "batchSubject", key = "#schoolId")
    public long count() {
        return batchSubjectRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
