package com.erp.repository;

import com.erp.entity.LessonPlan;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface LessonPlanRepository extends JpaRepository<LessonPlan, Long>, JpaSpecificationExecutor<LessonPlan> {

    @Query("SELECT e FROM LessonPlan e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<LessonPlan> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM LessonPlan e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<LessonPlan> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM LessonPlan e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<LessonPlan> findByIsActive(String isActive);
}
