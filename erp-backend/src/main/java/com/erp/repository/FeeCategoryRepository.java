package com.erp.repository;

import com.erp.entity.FeeCategory;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface FeeCategoryRepository extends JpaRepository<FeeCategory, Long>, JpaSpecificationExecutor<FeeCategory> {

    @Query("SELECT e FROM FeeCategory e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<FeeCategory> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM FeeCategory e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<FeeCategory> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM FeeCategory e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<FeeCategory> findByIsActive(String isActive);
}
