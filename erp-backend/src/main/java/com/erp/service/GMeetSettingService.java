package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.GMeetSetting;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.GMeetSettingRepository;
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
public class GMeetSettingService {

    private final GMeetSettingRepository gMeetSettingRepository;

    @Transactional(readOnly = true)
    public List<GMeetSetting> getAll() {
        Long schoolId = getSchoolId();
        return gMeetSettingRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<GMeetSetting> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return gMeetSettingRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<GMeetSetting> getById(Long id) {
        Long schoolId = getSchoolId();
        return gMeetSettingRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "gMeetSetting", allEntries = true)
    public GMeetSetting create(GMeetSetting entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return gMeetSettingRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "gMeetSetting", allEntries = true)
    public GMeetSetting update(Long id, GMeetSetting entity) {
        GMeetSetting existing = gMeetSettingRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("GMeetSetting", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return gMeetSettingRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "gMeetSetting", allEntries = true)
    public void delete(Long id) {
        GMeetSetting entity = gMeetSettingRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("GMeetSetting", "id", id));
        entity.setIsActive("no");
        gMeetSettingRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "gMeetSetting", key = "#schoolId")
    public long count() {
        return gMeetSettingRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
