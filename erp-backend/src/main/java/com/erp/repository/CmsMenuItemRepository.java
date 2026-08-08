package com.erp.repository;

import com.erp.entity.CmsMenuItem;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface CmsMenuItemRepository extends JpaRepository<CmsMenuItem, Long>, JpaSpecificationExecutor<CmsMenuItem> {

    @Query("SELECT e FROM CmsMenuItem e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<CmsMenuItem> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM CmsMenuItem e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<CmsMenuItem> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM CmsMenuItem e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<CmsMenuItem> findByIsActive(String isActive);
}
