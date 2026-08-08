package com.erp.repository;

import com.erp.entity.GMeetSetting;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface GMeetSettingRepository extends JpaRepository<GMeetSetting, Long>, JpaSpecificationExecutor<GMeetSetting> {

    @Query("SELECT e FROM GMeetSetting e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<GMeetSetting> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM GMeetSetting e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<GMeetSetting> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM GMeetSetting e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<GMeetSetting> findByIsActive(String isActive);
}
