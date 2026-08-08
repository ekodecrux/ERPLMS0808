package com.erp.service;

import com.erp.entity.Income;
import com.erp.repository.IncomeRepository;
import lombok.RequiredArgsConstructor;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.stereotype.Service;
import java.util.List;
import java.util.Optional;

@Service
@RequiredArgsConstructor
public class IncomeService {
    private final IncomeRepository repository;

    public List<Income> getAll() {
        return repository.findAll();
    }

    public Page<Income> getAll(Pageable pageable) {
        return repository.findAll(pageable);
    }

    public Optional<Income> getById(Long id) {
        return repository.findById(id);
    }

    public Income create(Income income) {
        return repository.save(income);
    }

    public void delete(Long id) {
        repository.deleteById(id);
    }
}
