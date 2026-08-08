package com.erp.service;

import com.erp.entity.Student;
import com.erp.entity.StudentAttendance;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.StudentAttendanceRepository;
import com.erp.tenant.TenantContext;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;

import java.time.LocalDate;
import java.util.List;
import java.util.Optional;

@Service
@RequiredArgsConstructor
@Slf4j
public class StudentAttendanceService {
    private final StudentAttendanceRepository studentAttendanceRepository;
    private final StudentService studentService;

    @Transactional(readOnly = true)
    public List<StudentAttendance> getAll() {
        Long schoolId = getSchoolId();
        return studentAttendanceRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Optional<StudentAttendance> getById(Long id) {
        Long schoolId = getSchoolId();
        return studentAttendanceRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional(readOnly = true)
    public List<StudentAttendance> getAttendance(Long studentId, String month, String year) {
        return studentAttendanceRepository.findByStudentId(studentId);
    }

    @Transactional(readOnly = true)
    public List<StudentAttendance> getAttendanceByClassSectionAndDate(Long classId, Long sectionId, LocalDate date) {
        return studentAttendanceRepository.findByClassIdAndSectionIdAndAttendanceDateAndSchoolId(
                classId, sectionId, date, getSchoolId());
    }

    @Transactional
    public StudentAttendance create(StudentAttendance entity) {
        entity.setSchoolId(getSchoolId());
        entity.setIsActive("yes");
        return studentAttendanceRepository.save(entity);
    }

    @Transactional
    public List<StudentAttendance> saveAll(List<StudentAttendance> attendances) {
        Long schoolId = getSchoolId();
        for (StudentAttendance attendance : attendances) {
            attendance.setSchoolId(schoolId);
            attendance.setIsActive("yes");
        }
        return studentAttendanceRepository.saveAll(attendances);
    }

    @Transactional
    public StudentAttendance update(Long id, StudentAttendance entity) {
        StudentAttendance existing = studentAttendanceRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("StudentAttendance", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        return studentAttendanceRepository.save(entity);
    }

    @Transactional
    public void delete(Long id) {
        StudentAttendance entity = studentAttendanceRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("StudentAttendance", "id", id));
        entity.setIsActive("no");
        studentAttendanceRepository.save(entity);
    }

    @Transactional
    public void markAbsentForToday() {
        log.info("Marking absent students for today");
        List<Student> students = studentService.getAll();
        LocalDate today = LocalDate.now();
        for (Student student : students) {
            boolean exists = studentAttendanceRepository.existsByStudentIdAndAttendanceDate(student.getId(), today);
            if (!exists) {
                StudentAttendance attendance = new StudentAttendance();
                attendance.setStudentId(student.getId());
                attendance.setAttendanceDate(today);
                attendance.setIsActive("yes");
                attendance.setSchoolId(getSchoolId());
                studentAttendanceRepository.save(attendance);
            }
        }
    }

    @Transactional(readOnly = true)
    public long count() {
        return studentAttendanceRepository.countBySchoolId(getSchoolId());
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        return Long.parseLong(tenantId);
    }
}
