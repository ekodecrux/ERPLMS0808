package com.erp.service;

import com.erp.entity.Library;
import com.erp.repository.LibraryRepository;
import lombok.RequiredArgsConstructor;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.stereotype.Service;
import java.util.List;
import java.util.Optional;

@Service
@RequiredArgsConstructor
public class LibraryService {
    private final LibraryRepository repository;

    public List<Library> getAll() {
        return repository.findAll();
    }

    public Page<Library> getAll(Pageable pageable) {
        return repository.findAll(pageable);
    }

    public Optional<Library> getById(Long id) {
        return repository.findById(id);
    }

    public Library create(Library library) {
        return repository.save(library);
    }

    public Library update(Long id, Library library) {
        library.setId(id);
        return repository.save(library);
    }

    public void delete(Long id) {
        repository.deleteById(id);
    }
}
