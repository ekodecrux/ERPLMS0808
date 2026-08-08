package com.erp.repository;

import com.erp.entity.ZoomSetting;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface ZoomSettingRepository extends JpaRepository<ZoomSetting, Long>, JpaSpecificationExecutor<ZoomSetting> {

    @Query("SELECT e FROM ZoomSetting e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<ZoomSetting> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM ZoomSetting e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<ZoomSetting> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM ZoomSetting e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<ZoomSetting> findByIsActive(String isActive);
}
