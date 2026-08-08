package com.erp.repository;

import com.erp.entity.IClockTransaction;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface IClockTransactionRepository extends JpaRepository<IClockTransaction, Long>, JpaSpecificationExecutor<IClockTransaction> {

    @Query("SELECT e FROM IClockTransaction e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<IClockTransaction> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM IClockTransaction e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<IClockTransaction> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM IClockTransaction e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<IClockTransaction> findByIsActive(String isActive);
}
