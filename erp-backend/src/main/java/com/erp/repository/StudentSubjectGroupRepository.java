package com.erp.repository;

import com.erp.entity.StudentSubjectGroup;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface StudentSubjectGroupRepository extends JpaRepository<StudentSubjectGroup, Long>, JpaSpecificationExecutor<StudentSubjectGroup> {

    @Query("SELECT e FROM StudentSubjectGroup e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<StudentSubjectGroup> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM StudentSubjectGroup e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<StudentSubjectGroup> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM StudentSubjectGroup e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<StudentSubjectGroup> findByIsActive(String isActive);
}
