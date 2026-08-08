package com.erp.repository;

import com.erp.entity.FeeSessionGroup;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface FeeSessionGroupRepository extends JpaRepository<FeeSessionGroup, Long>, JpaSpecificationExecutor<FeeSessionGroup> {

    @Query("SELECT e FROM FeeSessionGroup e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<FeeSessionGroup> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM FeeSessionGroup e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<FeeSessionGroup> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM FeeSessionGroup e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<FeeSessionGroup> findByIsActive(String isActive);
}
