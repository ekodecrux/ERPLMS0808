package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Homework;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.HomeworkRepository;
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
public class HomeworkService {

    private final HomeworkRepository homeworkRepository;

    @Transactional(readOnly = true)
    public List<Homework> getAll() {
        Long schoolId = getSchoolId();
        return homeworkRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Homework> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return homeworkRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Homework> getById(Long id) {
        Long schoolId = getSchoolId();
        return homeworkRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "homework", allEntries = true)
    public Homework create(Homework entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return homeworkRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "homework", allEntries = true)
    public Homework update(Long id, Homework entity) {
        Homework existing = homeworkRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Homework", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return homeworkRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "homework", allEntries = true)
    public void delete(Long id) {
        Homework entity = homeworkRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Homework", "id", id));
        entity.setIsActive("no");
        homeworkRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "homework", key = "#schoolId")
    public long count() {
        return homeworkRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
