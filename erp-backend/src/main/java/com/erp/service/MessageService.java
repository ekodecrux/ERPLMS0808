package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Message;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.MessageRepository;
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
public class MessageService {

    private final MessageRepository messageRepository;

    @Transactional(readOnly = true)
    public List<Message> getAll() {
        Long schoolId = getSchoolId();
        return messageRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Message> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return messageRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Message> getById(Long id) {
        Long schoolId = getSchoolId();
        return messageRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "message", allEntries = true)
    public Message create(Message entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return messageRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "message", allEntries = true)
    public Message update(Long id, Message entity) {
        Message existing = messageRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Message", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return messageRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "message", allEntries = true)
    public void delete(Long id) {
        Message entity = messageRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Message", "id", id));
        entity.setIsActive("no");
        messageRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "message", key = "#schoolId")
    public long count() {
        return messageRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
