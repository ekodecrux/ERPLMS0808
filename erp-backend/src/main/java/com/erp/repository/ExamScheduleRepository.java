package com.erp.repository;

import com.erp.entity.ExamSchedule;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface ExamScheduleRepository extends JpaRepository<ExamSchedule, Long>, JpaSpecificationExecutor<ExamSchedule> {

    @Query("SELECT e FROM ExamSchedule e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<ExamSchedule> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM ExamSchedule e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<ExamSchedule> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM ExamSchedule e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<ExamSchedule> findByIsActive(String isActive);
}
