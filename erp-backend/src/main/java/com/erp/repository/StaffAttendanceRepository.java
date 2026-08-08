package com.erp.repository;

import com.erp.entity.StaffAttendance;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface StaffAttendanceRepository extends JpaRepository<StaffAttendance, Long>, JpaSpecificationExecutor<StaffAttendance> {

    @Query("SELECT e FROM StaffAttendance e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<StaffAttendance> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM StaffAttendance e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<StaffAttendance> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM StaffAttendance e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<StaffAttendance> findByIsActive(String isActive);
}
