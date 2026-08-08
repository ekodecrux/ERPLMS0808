package com.erp.repository;

import com.erp.entity.CmsPageContent;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface CmsPageContentRepository extends JpaRepository<CmsPageContent, Long>, JpaSpecificationExecutor<CmsPageContent> {

    @Query("SELECT e FROM CmsPageContent e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<CmsPageContent> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM CmsPageContent e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<CmsPageContent> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM CmsPageContent e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<CmsPageContent> findByIsActive(String isActive);
}
