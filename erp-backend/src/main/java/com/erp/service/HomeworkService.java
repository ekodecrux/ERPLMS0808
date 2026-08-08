package com.erp.service;

import com.erp.entity.Homework;
import com.erp.repository.HomeworkRepository;
import lombok.RequiredArgsConstructor;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.stereotype.Service;
import java.util.List;
import java.util.Optional;

@Service
@RequiredArgsConstructor
public class HomeworkService {
    private final HomeworkRepository repository;

    public List<Homework> getAll() {
        return repository.findAll();
    }

    public Page<Homework> getAll(Pageable pageable) {
        return repository.findAll(pageable);
    }

    public Optional<Homework> getById(Long id) {
        return repository.findById(id);
    }

    public Homework create(Homework homework) {
        return repository.save(homework);
    }

    public Homework update(Long id, Homework homework) {
        homework.setId(id);
        return repository.save(homework);
    }

    public void delete(Long id) {
        repository.deleteById(id);
    }
}
