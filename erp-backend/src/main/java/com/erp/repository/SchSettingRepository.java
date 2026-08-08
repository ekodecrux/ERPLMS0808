package com.erp.repository;

import com.erp.entity.SchSetting;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;
import java.util.List;
import java.util.Optional;

@Repository
public interface SchSettingRepository extends JpaRepository<SchSetting, Long> {
    Optional<SchSetting> findBySettingKey(String key);
    
    @Query("SELECT s FROM SchSetting s WHERE s.schoolId = :schoolId AND s.isActive = 'yes'")
    List<SchSetting> findBySchoolId(@Param("schoolId") Long schoolId);
    
    long countBySchoolId(@Param("schoolId") Long schoolId);
}
