package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Setting;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.SettingRepository;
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
public class SettingService {

    private final SettingRepository settingRepository;

    @Transactional(readOnly = true)
    public List<Setting> getAll() {
        Long schoolId = getSchoolId();
        return settingRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Setting> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return settingRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Setting> getById(Long id) {
        Long schoolId = getSchoolId();
        return settingRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "setting", allEntries = true)
    public Setting create(Setting entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return settingRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "setting", allEntries = true)
    public Setting update(Long id, Setting entity) {
        Setting existing = settingRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Setting", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return settingRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "setting", allEntries = true)
    public void delete(Long id) {
        Setting entity = settingRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Setting", "id", id));
        entity.setIsActive("no");
        settingRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "setting", key = "#schoolId")
    public long count() {
        return settingRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
