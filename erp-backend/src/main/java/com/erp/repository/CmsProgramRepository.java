package com.erp.repository;

import com.erp.entity.CmsProgram;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface CmsProgramRepository extends JpaRepository<CmsProgram, Long>, JpaSpecificationExecutor<CmsProgram> {

    @Query("SELECT e FROM CmsProgram e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<CmsProgram> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM CmsProgram e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<CmsProgram> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM CmsProgram e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<CmsProgram> findByIsActive(String isActive);
}
