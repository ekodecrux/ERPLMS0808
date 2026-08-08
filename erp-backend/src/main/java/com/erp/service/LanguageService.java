package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Language;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.LanguageRepository;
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
public class LanguageService {

    private final LanguageRepository languageRepository;

    @Transactional(readOnly = true)
    public List<Language> getAll() {
        Long schoolId = getSchoolId();
        return languageRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Language> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return languageRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Language> getById(Long id) {
        Long schoolId = getSchoolId();
        return languageRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "language", allEntries = true)
    public Language create(Language entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return languageRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "language", allEntries = true)
    public Language update(Long id, Language entity) {
        Language existing = languageRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Language", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return languageRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "language", allEntries = true)
    public void delete(Long id) {
        Language entity = languageRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Language", "id", id));
        entity.setIsActive("no");
        languageRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "language", key = "#schoolId")
    public long count() {
        return languageRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
