package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.GMeet;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.GMeetRepository;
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
public class GMeetService {

    private final GMeetRepository gMeetRepository;

    @Transactional(readOnly = true)
    public List<GMeet> getAll() {
        Long schoolId = getSchoolId();
        return gMeetRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<GMeet> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return gMeetRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<GMeet> getById(Long id) {
        Long schoolId = getSchoolId();
        return gMeetRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "gMeet", allEntries = true)
    public GMeet create(GMeet entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return gMeetRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "gMeet", allEntries = true)
    public GMeet update(Long id, GMeet entity) {
        GMeet existing = gMeetRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("GMeet", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return gMeetRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "gMeet", allEntries = true)
    public void delete(Long id) {
        GMeet entity = gMeetRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("GMeet", "id", id));
        entity.setIsActive("no");
        gMeetRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "gMeet", key = "#schoolId")
    public long count() {
        return gMeetRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
