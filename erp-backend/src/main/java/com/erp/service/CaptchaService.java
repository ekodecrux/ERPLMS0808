package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Captcha;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.CaptchaRepository;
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
public class CaptchaService {

    private final CaptchaRepository captchaRepository;

    @Transactional(readOnly = true)
    public List<Captcha> getAll() {
        Long schoolId = getSchoolId();
        return captchaRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Captcha> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return captchaRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Captcha> getById(Long id) {
        Long schoolId = getSchoolId();
        return captchaRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "captcha", allEntries = true)
    public Captcha create(Captcha entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return captchaRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "captcha", allEntries = true)
    public Captcha update(Long id, Captcha entity) {
        Captcha existing = captchaRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Captcha", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return captchaRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "captcha", allEntries = true)
    public void delete(Long id) {
        Captcha entity = captchaRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Captcha", "id", id));
        entity.setIsActive("no");
        captchaRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "captcha", key = "#schoolId")
    public long count() {
        return captchaRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
