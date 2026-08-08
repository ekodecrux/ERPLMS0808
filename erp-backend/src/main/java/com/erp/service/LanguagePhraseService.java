package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.LanguagePhrase;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.LanguagePhraseRepository;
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
public class LanguagePhraseService {

    private final LanguagePhraseRepository languagePhraseRepository;

    @Transactional(readOnly = true)
    public List<LanguagePhrase> getAll() {
        Long schoolId = getSchoolId();
        return languagePhraseRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<LanguagePhrase> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return languagePhraseRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<LanguagePhrase> getById(Long id) {
        Long schoolId = getSchoolId();
        return languagePhraseRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "languagePhrase", allEntries = true)
    public LanguagePhrase create(LanguagePhrase entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return languagePhraseRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "languagePhrase", allEntries = true)
    public LanguagePhrase update(Long id, LanguagePhrase entity) {
        LanguagePhrase existing = languagePhraseRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("LanguagePhrase", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return languagePhraseRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "languagePhrase", allEntries = true)
    public void delete(Long id) {
        LanguagePhrase entity = languagePhraseRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("LanguagePhrase", "id", id));
        entity.setIsActive("no");
        languagePhraseRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "languagePhrase", key = "#schoolId")
    public long count() {
        return languagePhraseRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
