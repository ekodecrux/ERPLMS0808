package com.erp.repository;

import com.erp.entity.BatchSubject;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface BatchSubjectRepository extends JpaRepository<BatchSubject, Long>, JpaSpecificationExecutor<BatchSubject> {

    @Query("SELECT e FROM BatchSubject e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<BatchSubject> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM BatchSubject e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<BatchSubject> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM BatchSubject e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<BatchSubject> findByIsActive(String isActive);
}
