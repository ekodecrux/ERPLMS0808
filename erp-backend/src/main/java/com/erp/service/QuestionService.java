package com.erp.service;

import com.erp.dto.response.ApiResponse;
import com.erp.entity.Question;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.QuestionRepository;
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
public class QuestionService {

    private final QuestionRepository questionRepository;

    @Transactional(readOnly = true)
    public List<Question> getAll() {
        Long schoolId = getSchoolId();
        return questionRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<Question> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return questionRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<Question> getById(Long id) {
        Long schoolId = getSchoolId();
        return questionRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    @CacheEvict(value = "question", allEntries = true)
    public Question create(Question entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return questionRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "question", allEntries = true)
    public Question update(Long id, Question entity) {
        Question existing = questionRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Question", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return questionRepository.save(entity);
    }

    @Transactional
    @CacheEvict(value = "question", allEntries = true)
    public void delete(Long id) {
        Question entity = questionRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("Question", "id", id));
        entity.setIsActive("no");
        questionRepository.save(entity);
    }

    @Transactional(readOnly = true)
    @Cacheable(value = "question", key = "#schoolId")
    public long count() {
        return questionRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
