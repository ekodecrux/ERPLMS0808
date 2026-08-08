package com.erp.repository;

import com.erp.entity.CmsMenu;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface CmsMenuRepository extends JpaRepository<CmsMenu, Long>, JpaSpecificationExecutor<CmsMenu> {

    @Query("SELECT e FROM CmsMenu e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<CmsMenu> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM CmsMenu e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<CmsMenu> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM CmsMenu e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<CmsMenu> findByIsActive(String isActive);
}
