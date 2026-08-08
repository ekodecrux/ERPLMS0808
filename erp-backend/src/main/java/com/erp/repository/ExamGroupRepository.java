package com.erp.repository;

import com.erp.entity.ExamGroup;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface ExamGroupRepository extends JpaRepository<ExamGroup, Long>, JpaSpecificationExecutor<ExamGroup> {

    @Query("SELECT e FROM ExamGroup e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<ExamGroup> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM ExamGroup e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<ExamGroup> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM ExamGroup e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<ExamGroup> findByIsActive(String isActive);
}
