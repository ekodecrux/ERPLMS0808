package com.erp.repository;

import com.erp.entity.AttendanceType;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface AttendanceTypeRepository extends JpaRepository<AttendanceType, Long>, JpaSpecificationExecutor<AttendanceType> {

    @Query("SELECT e FROM AttendanceType e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<AttendanceType> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM AttendanceType e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<AttendanceType> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM AttendanceType e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<AttendanceType> findByIsActive(String isActive);
}
