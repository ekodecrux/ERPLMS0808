package com.erp.repository;

import com.erp.entity.DisableReason;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface DisableReasonRepository extends JpaRepository<DisableReason, Long>, JpaSpecificationExecutor<DisableReason> {

    @Query("SELECT e FROM DisableReason e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<DisableReason> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM DisableReason e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<DisableReason> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM DisableReason e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<DisableReason> findByIsActive(String isActive);
}
