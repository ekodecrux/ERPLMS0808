package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.UserLog;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.UserLogRepository;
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
public class UserLogService {

    private final UserLogRepository userLogRepository;

    @Transactional(readOnly = true)
    public List<UserLog> getAll() {
        Long schoolId = getSchoolId();
        return userLogRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<UserLog> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return userLogRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<UserLog> getById(Long id) {
        Long schoolId = getSchoolId();
        return userLogRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "userLog", allEntries = true)
    public UserLog create(UserLog entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return userLogRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "userLog", allEntries = true)
    public UserLog update(Long id, UserLog entity) {
        UserLog existing = userLogRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("UserLog", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return userLogRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "userLog", allEntries = true)
    public void delete(Long id) {
        UserLog entity = userLogRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("UserLog", "id", id));
        entity.setIsActive("no");
        userLogRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "userLog", key = "#schoolId")
    public long count() {
        return userLogRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
