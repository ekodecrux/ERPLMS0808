package com.erp.repository;

import com.erp.entity.VisitorPurpose;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface VisitorPurposeRepository extends JpaRepository<VisitorPurpose, Long>, JpaSpecificationExecutor<VisitorPurpose> {

    @Query("SELECT e FROM VisitorPurpose e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<VisitorPurpose> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM VisitorPurpose e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<VisitorPurpose> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM VisitorPurpose e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<VisitorPurpose> findByIsActive(String isActive);
}
