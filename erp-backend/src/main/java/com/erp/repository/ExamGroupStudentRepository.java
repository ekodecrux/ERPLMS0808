package com.erp.repository;

import com.erp.entity.ExamGroupStudent;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface ExamGroupStudentRepository extends JpaRepository<ExamGroupStudent, Long>, JpaSpecificationExecutor<ExamGroupStudent> {

    @Query("SELECT e FROM ExamGroupStudent e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<ExamGroupStudent> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM ExamGroupStudent e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<ExamGroupStudent> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM ExamGroupStudent e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<ExamGroupStudent> findByIsActive(String isActive);
}
