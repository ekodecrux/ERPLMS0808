package com.erp.repository;

import com.erp.entity.FrontCmsSetting;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface FrontCmsSettingRepository extends JpaRepository<FrontCmsSetting, Long>, JpaSpecificationExecutor<FrontCmsSetting> {

    @Query("SELECT e FROM FrontCmsSetting e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<FrontCmsSetting> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM FrontCmsSetting e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<FrontCmsSetting> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM FrontCmsSetting e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<FrontCmsSetting> findByIsActive(String isActive);
}
