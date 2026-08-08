package com.erp.service;

import com.erp.entity.FrontCmsSetting;
import com.erp.repository.FrontCmsSettingRepository;
import com.erp.tenant.TenantContext;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;
import java.util.ArrayList;
import java.util.HashMap;
import java.util.List;
import java.util.Map;
import java.util.Optional;

@Service
@RequiredArgsConstructor
@Slf4j
public class FrontCmsSettingService {

    private final FrontCmsSettingRepository frontCmsSettingRepository;

    @Transactional(readOnly = true)
    public List<Map<String, String>> getAll() {
        Long schoolId = getSchoolId();
        List<FrontCmsSetting> settings = frontCmsSettingRepository.findBySchoolId(schoolId);
        List<Map<String, String>> result = new ArrayList<>();
        for (FrontCmsSetting s : settings) {
            Map<String, String> map = new HashMap<>();
            map.put("name", s.getName() != null ? s.getName() : "");
            map.put("description", s.getDescription() != null ? s.getDescription() : "");
            map.put("isActive", s.getIsActive() != null ? s.getIsActive() : "yes");
            result.add(map);
        }
        return result;
    }

    @Transactional(readOnly = true)
    public Optional<FrontCmsSetting> getById(Long id) {
        return frontCmsSettingRepository.findById(id);
    }

    @Transactional
    public FrontCmsSetting create(FrontCmsSetting entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return frontCmsSettingRepository.save(entity);
    }

    @Transactional
    public FrontCmsSetting update(Long id, FrontCmsSetting entity) {
        FrontCmsSetting existing = frontCmsSettingRepository.findById(id).orElseThrow();
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        entity.setCreatedAt(existing.getCreatedAt());
        return frontCmsSettingRepository.save(entity);
    }

    @Transactional
    public void delete(Long id) {
        FrontCmsSetting entity = frontCmsSettingRepository.findById(id).orElseThrow();
        entity.setIsActive("no");
        frontCmsSettingRepository.save(entity);
    }

    @Transactional
    public void updateSetting(String key, String value) {
        // Update a specific setting by name
        Optional<FrontCmsSetting> existing = frontCmsSettingRepository.findAll().stream()
                .filter(s -> key.equals(s.getName()))
                .findFirst();
        if (existing.isPresent()) {
            FrontCmsSetting s = existing.get();
            s.setDescription(value);
            frontCmsSettingRepository.save(s);
        }
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
