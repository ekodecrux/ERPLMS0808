package com.erp.service;

import com.erp.entity.FeeDeposit;
import com.erp.entity.StudentFee;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.FeeDepositRepository;
import com.erp.repository.StudentFeeRepository;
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
public class StudentFeeService {

    private final StudentFeeRepository studentFeeRepository;
    private final FeeDepositRepository feeDepositRepository;

    @Transactional(readOnly = true)
    public List<StudentFee> getAll() {
        Long schoolId = getSchoolId();
        return studentFeeRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Optional<StudentFee> getById(Long id) {
        Long schoolId = getSchoolId();
        return studentFeeRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional
    public StudentFee create(StudentFee entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return studentFeeRepository.save(entity);
    }

    @Transactional
    public StudentFee update(Long id, StudentFee entity) {
        StudentFee existing = studentFeeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("StudentFee", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return studentFeeRepository.save(entity);
    }

    @Transactional
    public void delete(Long id) {
        StudentFee entity = studentFeeRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("StudentFee", "id", id));
        entity.setIsActive("no");
        studentFeeRepository.save(entity);
    }

    @Transactional(readOnly = true)
    public List<FeeDeposit> getDeposits(Long studentId) {
        return feeDepositRepository.findByStudentId(studentId);
    }

    @Transactional(readOnly = true)
    public long count() {
        return studentFeeRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
