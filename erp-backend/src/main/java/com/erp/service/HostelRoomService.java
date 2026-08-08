package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.HostelRoom;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.HostelRoomRepository;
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
public class HostelRoomService {

    private final HostelRoomRepository hostelRoomRepository;

    @Transactional(readOnly = true)
    public List<HostelRoom> getAll() {
        Long schoolId = getSchoolId();
        return hostelRoomRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<HostelRoom> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return hostelRoomRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<HostelRoom> getById(Long id) {
        Long schoolId = getSchoolId();
        return hostelRoomRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "hostelRoom", allEntries = true)
    public HostelRoom create(HostelRoom entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return hostelRoomRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "hostelRoom", allEntries = true)
    public HostelRoom update(Long id, HostelRoom entity) {
        HostelRoom existing = hostelRoomRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("HostelRoom", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return hostelRoomRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "hostelRoom", allEntries = true)
    public void delete(Long id) {
        HostelRoom entity = hostelRoomRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("HostelRoom", "id", id));
        entity.setIsActive("no");
        hostelRoomRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "hostelRoom", key = "#schoolId")
    public long count() {
        return hostelRoomRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
