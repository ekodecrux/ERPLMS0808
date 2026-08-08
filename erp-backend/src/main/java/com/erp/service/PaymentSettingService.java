package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.PaymentSetting;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.PaymentSettingRepository;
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
public class PaymentSettingService {

    private final PaymentSettingRepository paymentSettingRepository;

    @Transactional(readOnly = true)
    public List<PaymentSetting> getAll() {
        Long schoolId = getSchoolId();
        return paymentSettingRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<PaymentSetting> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return paymentSettingRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<PaymentSetting> getById(Long id) {
        Long schoolId = getSchoolId();
        return paymentSettingRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "paymentSetting", allEntries = true)
    public PaymentSetting create(PaymentSetting entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return paymentSettingRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "paymentSetting", allEntries = true)
    public PaymentSetting update(Long id, PaymentSetting entity) {
        PaymentSetting existing = paymentSettingRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("PaymentSetting", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return paymentSettingRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "paymentSetting", allEntries = true)
    public void delete(Long id) {
        PaymentSetting entity = paymentSettingRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("PaymentSetting", "id", id));
        entity.setIsActive("no");
        paymentSettingRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "paymentSetting", key = "#schoolId")
    public long count() {
        return paymentSettingRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
