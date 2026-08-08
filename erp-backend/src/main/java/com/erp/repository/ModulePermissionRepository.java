package com.erp.repository;

import com.erp.entity.ModulePermission;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface ModulePermissionRepository extends JpaRepository<ModulePermission, Long>, JpaSpecificationExecutor<ModulePermission> {

    @Query("SELECT e FROM ModulePermission e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<ModulePermission> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM ModulePermission e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<ModulePermission> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM ModulePermission e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<ModulePermission> findByIsActive(String isActive);
}
