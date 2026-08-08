package com.erp.repository;

import com.erp.entity.GeneralCall;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface GeneralCallRepository extends JpaRepository<GeneralCall, Long>, JpaSpecificationExecutor<GeneralCall> {

    @Query("SELECT e FROM GeneralCall e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<GeneralCall> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM GeneralCall e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<GeneralCall> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM GeneralCall e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<GeneralCall> findByIsActive(String isActive);
}
