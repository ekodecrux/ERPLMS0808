package com.erp.repository;

import com.erp.entity.SmsConfig;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface SmsConfigRepository extends JpaRepository<SmsConfig, Long>, JpaSpecificationExecutor<SmsConfig> {

    @Query("SELECT e FROM SmsConfig e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<SmsConfig> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM SmsConfig e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<SmsConfig> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM SmsConfig e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<SmsConfig> findByIsActive(String isActive);
}
