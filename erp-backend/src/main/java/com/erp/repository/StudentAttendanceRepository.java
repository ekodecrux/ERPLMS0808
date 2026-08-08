package com.erp.repository;

import com.erp.entity.StudentAttendance;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.time.LocalDate;
import java.util.List;
import java.util.Optional;

@Repository
public interface StudentAttendanceRepository extends JpaRepository<StudentAttendance, Long>, JpaSpecificationExecutor<StudentAttendance> {
    @Query("SELECT e FROM StudentAttendance e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<StudentAttendance> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM StudentAttendance e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<StudentAttendance> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM StudentAttendance e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<StudentAttendance> findByStudentId(Long studentId);
    
    List<StudentAttendance> findByIsActive(String isActive);
    
    boolean existsByStudentIdAndAttendanceDate(Long studentId, LocalDate attendanceDate);

    @Query("SELECT e FROM StudentAttendance e WHERE e.classId = :classId AND e.sectionId = :sectionId AND e.attendanceDate = :date AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<StudentAttendance> findByClassIdAndSectionIdAndAttendanceDateAndSchoolId(
            @Param("classId") Long classId, 
            @Param("sectionId") Long sectionId, 
            @Param("date") LocalDate date, 
            @Param("schoolId") Long schoolId);
}
