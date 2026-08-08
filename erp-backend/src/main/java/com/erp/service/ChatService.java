package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Chat;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ChatRepository;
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
public class ChatService {

    private final ChatRepository chatRepository;

    @Transactional(readOnly = true)
    public List<Chat> getAll() {
        Long schoolId = getSchoolId();
        return chatRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Chat> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return chatRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Chat> getById(Long id) {
        Long schoolId = getSchoolId();
        return chatRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "chat", allEntries = true)
    public Chat create(Chat entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return chatRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "chat", allEntries = true)
    public Chat update(Long id, Chat entity) {
        Chat existing = chatRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Chat", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return chatRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "chat", allEntries = true)
    public void delete(Long id) {
        Chat entity = chatRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Chat", "id", id));
        entity.setIsActive("no");
        chatRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "chat", key = "#schoolId")
    public long count() {
        return chatRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
