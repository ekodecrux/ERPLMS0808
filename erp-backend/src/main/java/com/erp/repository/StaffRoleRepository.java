package com.erp.repository;

import com.erp.entity.StaffRole;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface StaffRoleRepository extends JpaRepository<StaffRole, Long>, JpaSpecificationExecutor<StaffRole> {

    @Query("SELECT e FROM StaffRole e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<StaffRole> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM StaffRole e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<StaffRole> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM StaffRole e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<StaffRole> findByIsActive(String isActive);
}
