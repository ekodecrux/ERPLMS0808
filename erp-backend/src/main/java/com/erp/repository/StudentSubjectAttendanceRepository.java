package com.erp.repository;

import com.erp.entity.StudentSubjectAttendance;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface StudentSubjectAttendanceRepository extends JpaRepository<StudentSubjectAttendance, Long>, JpaSpecificationExecutor<StudentSubjectAttendance> {

    @Query("SELECT e FROM StudentSubjectAttendance e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<StudentSubjectAttendance> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM StudentSubjectAttendance e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<StudentSubjectAttendance> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM StudentSubjectAttendance e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<StudentSubjectAttendance> findByIsActive(String isActive);
}
