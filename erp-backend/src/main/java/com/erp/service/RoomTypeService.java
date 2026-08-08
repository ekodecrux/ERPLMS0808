package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.RoomType;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.RoomTypeRepository;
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
public class RoomTypeService {

    private final RoomTypeRepository roomTypeRepository;

    @Transactional(readOnly = true)
    public List<RoomType> getAll() {
        Long schoolId = getSchoolId();
        return roomTypeRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<RoomType> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return roomTypeRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<RoomType> getById(Long id) {
        Long schoolId = getSchoolId();
        return roomTypeRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "roomType", allEntries = true)
    public RoomType create(RoomType entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return roomTypeRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "roomType", allEntries = true)
    public RoomType update(Long id, RoomType entity) {
        RoomType existing = roomTypeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("RoomType", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return roomTypeRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "roomType", allEntries = true)
    public void delete(Long id) {
        RoomType entity = roomTypeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("RoomType", "id", id));
        entity.setIsActive("no");
        roomTypeRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "roomType", key = "#schoolId")
    public long count() {
        return roomTypeRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
