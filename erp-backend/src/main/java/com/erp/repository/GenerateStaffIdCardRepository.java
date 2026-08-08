package com.erp.repository;

import com.erp.entity.GenerateStaffIdCard;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface GenerateStaffIdCardRepository extends JpaRepository<GenerateStaffIdCard, Long>, JpaSpecificationExecutor<GenerateStaffIdCard> {

    @Query("SELECT e FROM GenerateStaffIdCard e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<GenerateStaffIdCard> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM GenerateStaffIdCard e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<GenerateStaffIdCard> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM GenerateStaffIdCard e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<GenerateStaffIdCard> findByIsActive(String isActive);
}
