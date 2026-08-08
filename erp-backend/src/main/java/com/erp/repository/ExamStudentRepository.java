package com.erp.repository;

import com.erp.entity.ExamStudent;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface ExamStudentRepository extends JpaRepository<ExamStudent, Long>, JpaSpecificationExecutor<ExamStudent> {

    @Query("SELECT e FROM ExamStudent e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<ExamStudent> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM ExamStudent e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<ExamStudent> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM ExamStudent e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<ExamStudent> findByIsActive(String isActive);
}
