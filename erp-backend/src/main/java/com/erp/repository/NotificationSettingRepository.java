package com.erp.repository;

import com.erp.entity.NotificationSetting;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface NotificationSettingRepository extends JpaRepository<NotificationSetting, Long>, JpaSpecificationExecutor<NotificationSetting> {

    @Query("SELECT e FROM NotificationSetting e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<NotificationSetting> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM NotificationSetting e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<NotificationSetting> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM NotificationSetting e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<NotificationSetting> findByIsActive(String isActive);
}
