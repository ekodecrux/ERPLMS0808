package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ZoomSetting;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ZoomSettingRepository;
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
public class ZoomSettingService {

    private final ZoomSettingRepository zoomSettingRepository;

    @Transactional(readOnly = true)
    public List<ZoomSetting> getAll() {
        Long schoolId = getSchoolId();
        return zoomSettingRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<ZoomSetting> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return zoomSettingRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<ZoomSetting> getById(Long id) {
        Long schoolId = getSchoolId();
        return zoomSettingRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "zoomSetting", allEntries = true)
    public ZoomSetting create(ZoomSetting entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return zoomSettingRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "zoomSetting", allEntries = true)
    public ZoomSetting update(Long id, ZoomSetting entity) {
        ZoomSetting existing = zoomSettingRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ZoomSetting", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return zoomSettingRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "zoomSetting", allEntries = true)
    public void delete(Long id) {
        ZoomSetting entity = zoomSettingRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ZoomSetting", "id", id));
        entity.setIsActive("no");
        zoomSettingRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "zoomSetting", key = "#schoolId")
    public long count() {
        return zoomSettingRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
