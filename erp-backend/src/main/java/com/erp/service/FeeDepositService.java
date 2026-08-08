package com.erp.service;

import com.erp.entity.FeeDeposit;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.FeeDepositRepository;
import com.erp.tenant.TenantContext;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;
import java.util.List;
import java.util.Optional;

@Service
@RequiredArgsConstructor
@Slf4j
public class FeeDepositService {

    private final FeeDepositRepository feeDepositRepository;

    @Transactional(readOnly = true)
    public List<FeeDeposit> getAll() {
        Long schoolId = getSchoolId();
        return feeDepositRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Optional<FeeDeposit> getById(Long id) {
        Long schoolId = getSchoolId();
        return feeDepositRepository.findById(id).filter(f -> f.getSchoolId().equals(schoolId));
    }

    @Transactional
    public FeeDeposit create(FeeDeposit entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return feeDepositRepository.save(entity);
    }

    @Transactional
    public FeeDeposit update(Long id, FeeDeposit entity) {
        FeeDeposit existing = feeDepositRepository.findById(id)
                .filter(f -> f.getSchoolId().equals(getSchoolId()))
                .orElseThrow(() -> new ResourceNotFoundException("FeeDeposit", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        entity.setCreatedAt(existing.getCreatedAt());
        return feeDepositRepository.save(entity);
    }

    @Transactional
    public void delete(Long id) {
        FeeDeposit entity = feeDepositRepository.findById(id)
                .filter(f -> f.getSchoolId().equals(getSchoolId()))
                .orElseThrow(() -> new ResourceNotFoundException("FeeDeposit", "id", id));
        entity.setIsActive("no");
        feeDepositRepository.save(entity);
    }

    @Transactional(readOnly = true)
    public List<FeeDeposit> getByStudentId(Long studentId) {
        return feeDepositRepository.findByStudentId(studentId);
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
