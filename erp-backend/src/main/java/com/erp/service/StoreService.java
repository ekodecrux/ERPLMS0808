package com.erp.service;

import com.erp.entity.Store;
import com.erp.repository.StoreRepository;
import lombok.RequiredArgsConstructor;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.stereotype.Service;
import java.util.List;
import java.util.Optional;

@Service
@RequiredArgsConstructor
public class StoreService {
    private final StoreRepository repository;

    public List<Store> getAll() {
        return repository.findAll();
    }

    public Page<Store> getAll(Pageable pageable) {
        return repository.findAll(pageable);
    }

    public Optional<Store> getById(Long id) {
        return repository.findById(id);
    }

    public Store create(Store store) {
        return repository.save(store);
    }

    public Store update(Long id, Store store) {
        store.setId(id);
        return repository.save(store);
    }

    public void delete(Long id) {
        repository.deleteById(id);
    }
}
