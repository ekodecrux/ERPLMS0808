package com.erp.repository;

import com.erp.entity.IncomeHead;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface IncomeHeadRepository extends JpaRepository<IncomeHead, Long>, JpaSpecificationExecutor<IncomeHead> {

    @Query("SELECT e FROM IncomeHead e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<IncomeHead> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM IncomeHead e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<IncomeHead> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM IncomeHead e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<IncomeHead> findByIsActive(String isActive);
}
