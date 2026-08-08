package com.erp.repository;

import com.erp.entity.CmsMedia;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface CmsMediaRepository extends JpaRepository<CmsMedia, Long>, JpaSpecificationExecutor<CmsMedia> {

    @Query("SELECT e FROM CmsMedia e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<CmsMedia> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM CmsMedia e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<CmsMedia> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM CmsMedia e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<CmsMedia> findByIsActive(String isActive);
}
