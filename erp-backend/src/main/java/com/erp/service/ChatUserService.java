package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.ChatUser;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.ChatUserRepository;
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
public class ChatUserService {

    private final ChatUserRepository chatUserRepository;

    @Transactional(readOnly = true)
    public List<ChatUser> getAll() {
        Long schoolId = getSchoolId();
        return chatUserRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<ChatUser> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return chatUserRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<ChatUser> getById(Long id) {
        Long schoolId = getSchoolId();
        return chatUserRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "chatUser", allEntries = true)
    public ChatUser create(ChatUser entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return chatUserRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "chatUser", allEntries = true)
    public ChatUser update(Long id, ChatUser entity) {
        ChatUser existing = chatUserRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ChatUser", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return chatUserRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "chatUser", allEntries = true)
    public void delete(Long id) {
        ChatUser entity = chatUserRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("ChatUser", "id", id));
        entity.setIsActive("no");
        chatUserRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "chatUser", key = "#schoolId")
    public long count() {
        return chatUserRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
