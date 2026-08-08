package com.erp.repository;

import com.erp.entity.FeeDeposit;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;
import java.util.List;

@Repository
public interface FeeDepositRepository extends JpaRepository<FeeDeposit, Long> {
    List<FeeDeposit> findByStudentId(Long studentId);
    
    @Query("SELECT f FROM FeeDeposit f WHERE f.schoolId = :schoolId AND f.isActive = 'yes'")
    List<FeeDeposit> findBySchoolId(@Param("schoolId") Long schoolId);
    
    long countBySchoolId(@Param("schoolId") Long schoolId);
}
