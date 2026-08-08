package com.erp.service;

import com.erp.entity.Certificate;
import com.erp.repository.CertificateRepository;
import lombok.RequiredArgsConstructor;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.stereotype.Service;
import java.util.List;
import java.util.Optional;

@Service
@RequiredArgsConstructor
public class CertificateService {
    private final CertificateRepository repository;

    public List<Certificate> getAll() {
        return repository.findAll();
    }

    public Page<Certificate> getAll(Pageable pageable) {
        return repository.findAll(pageable);
    }

    public Optional<Certificate> getById(Long id) {
        return repository.findById(id);
    }

    public Certificate create(Certificate certificate) {
        return repository.save(certificate);
    }

    public Certificate update(Long id, Certificate certificate) {
        certificate.setId(id);
        return repository.save(certificate);
    }

    public void delete(Long id) {
        repository.deleteById(id);
    }
}
