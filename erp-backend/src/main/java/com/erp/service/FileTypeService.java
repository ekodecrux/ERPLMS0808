package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.FileType;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.FileTypeRepository;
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
public class FileTypeService {

    private final FileTypeRepository fileTypeRepository;

    @Transactional(readOnly = true)
    public List<FileType> getAll() {
        Long schoolId = getSchoolId();
        return fileTypeRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<FileType> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return fileTypeRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<FileType> getById(Long id) {
        Long schoolId = getSchoolId();
        return fileTypeRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "fileType", allEntries = true)
    public FileType create(FileType entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return fileTypeRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "fileType", allEntries = true)
    public FileType update(Long id, FileType entity) {
        FileType existing = fileTypeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("FileType", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return fileTypeRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "fileType", allEntries = true)
    public void delete(Long id) {
        FileType entity = fileTypeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("FileType", "id", id));
        entity.setIsActive("no");
        fileTypeRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "fileType", key = "#schoolId")
    public long count() {
        return fileTypeRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
