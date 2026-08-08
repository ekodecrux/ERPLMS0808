package com.erp.service;

import com.erp.entity.School;
import com.erp.exception.ResourceAlreadyExistsException;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.SchoolRepository;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;
import java.util.List;
import java.util.Optional;

@Service
@RequiredArgsConstructor
@Slf4j
public class TenantProvisioningService {

    private final SchoolRepository schoolRepository;

    @Transactional
    public School provisionTenant(String schoolName, String domain) {
        // Check if school already exists
        Optional<School> existing = schoolRepository.findByDomain(domain);
        if (existing.isPresent()) {
            throw new ResourceAlreadyExistsException("School", "domain", domain);
        }
        
        School school = new School();
        school.setSchoolName(schoolName);
        school.setDomain(domain);
        school.setIsActive("yes");
        School saved = schoolRepository.save(school);
        log.info("Provisioned new tenant: {} with schema: {}", schoolName, saved.getId());
        return saved;
    }

    @Transactional(readOnly = true)
    public List<School> getAllTenants() {
        return schoolRepository.findAll();
    }

    @Transactional(readOnly = true)
    public Optional<School> getTenant(Long id) {
        return schoolRepository.findById(id);
    }

    @Transactional
    public void deprovisionTenant(Long id) {
        School school = schoolRepository.findById(id)
                .orElseThrow(() -> new ResourceNotFoundException("School", "id", id));
        school.setIsActive("no");
        schoolRepository.save(school);
        log.info("Deprovisioned tenant: {}", id);
    }

    @Transactional
    public School updateTenant(Long id, String schoolName, String domain) {
        School school = schoolRepository.findById(id)
                .orElseThrow(() -> new ResourceNotFoundException("School", "id", id));
        school.setSchoolName(schoolName);
        school.setDomain(domain);
        return schoolRepository.save(school);
    }
}
