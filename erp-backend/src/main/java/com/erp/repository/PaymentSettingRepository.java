package com.erp.repository;

import com.erp.entity.PaymentSetting;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface PaymentSettingRepository extends JpaRepository<PaymentSetting, Long>, JpaSpecificationExecutor<PaymentSetting> {

    @Query("SELECT e FROM PaymentSetting e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<PaymentSetting> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM PaymentSetting e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<PaymentSetting> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM PaymentSetting e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<PaymentSetting> findByIsActive(String isActive);
}
