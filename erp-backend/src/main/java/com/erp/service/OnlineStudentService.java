package com.erp.service;

import com.erp.entity.OnlineAdmission;
import com.erp.repository.OnlineAdmissionRepository;
import com.erp.exception.ResourceNotFoundException;
import com.erp.tenant.TenantContext;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;

import java.time.LocalDate;
import java.util.*;

@Service
@RequiredArgsConstructor
@Slf4j
public class OnlineStudentService {

    private final OnlineAdmissionRepository onlineAdmissionRepository;

    @Transactional(readOnly = true)
    public List<OnlineAdmission> getAll() {
        Long schoolId = getSchoolId();
        return onlineAdmissionRepository.findBySchoolId(schoolId);
    }

    @Transactional
    public Map<String, Object> submitAdmission(Map<String, Object> request) {
        OnlineAdmission admission = new OnlineAdmission();
        admission.setFirstname((String) request.get("firstname"));
        admission.setMiddlename((String) request.getOrDefault("middlename", ""));
        admission.setLastname((String) request.get("lastname"));
        admission.setGender((String) request.get("gender"));
        admission.setEmail((String) request.get("email"));
        admission.setMobile((String) request.get("mobile"));
        admission.setAddress((String) request.getOrDefault("address", ""));
        admission.setFatherName((String) request.get("father_name"));
        admission.setFatherPhone((String) request.get("father_phone"));
        admission.setMotherName((String) request.get("mother_name"));
        admission.setMotherPhone((String) request.get("mother_phone"));
        admission.setSchoolId(getSchoolId());
        admission.setStatus("pending");
        admission.setIsActive("yes");
        
        admission = onlineAdmissionRepository.save(admission);

        Map<String, Object> result = new HashMap<>();
        result.put("id", admission.getId());
        result.put("status", "pending");
        result.put("message", "Your admission application has been submitted successfully");
        return result;
    }

    @Transactional(readOnly = true)
    public Map<String, Object> getAdmissionStatus(Long id) {
        OnlineAdmission admission = onlineAdmissionRepository.findById(id)
                .orElseThrow(() -> new ResourceNotFoundException("OnlineAdmission", "id", id));
        
        Map<String, Object> result = new HashMap<>();
        result.put("id", admission.getId());
        result.put("status", admission.getStatus());
        result.put("name", admission.getFirstname() + " " + admission.getLastname());
        return result;
    }

    @Transactional
    public OnlineAdmission create(OnlineAdmission entity) {
        entity.setSchoolId(getSchoolId());
        entity.setStatus("pending");
        entity.setIsActive("yes");
        return onlineAdmissionRepository.save(entity);
    }

    @Transactional
    public void updateStatus(Long id, String status) {
        OnlineAdmission admission = onlineAdmissionRepository.findById(id)
                .orElseThrow(() -> new ResourceNotFoundException("OnlineAdmission", "id", id));
        admission.setStatus(status);
        onlineAdmissionRepository.save(admission);
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
