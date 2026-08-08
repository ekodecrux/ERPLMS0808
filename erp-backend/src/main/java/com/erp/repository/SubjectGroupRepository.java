package com.erp.repository;

import com.erp.entity.SubjectGroup;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface SubjectGroupRepository extends JpaRepository<SubjectGroup, Long>, JpaSpecificationExecutor<SubjectGroup> {

    @Query("SELECT e FROM SubjectGroup e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<SubjectGroup> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM SubjectGroup e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<SubjectGroup> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM SubjectGroup e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<SubjectGroup> findByIsActive(String isActive);
}
