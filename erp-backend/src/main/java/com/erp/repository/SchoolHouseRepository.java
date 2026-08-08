package com.erp.repository;

import com.erp.entity.SchoolHouse;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface SchoolHouseRepository extends JpaRepository<SchoolHouse, Long>, JpaSpecificationExecutor<SchoolHouse> {

    @Query("SELECT e FROM SchoolHouse e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<SchoolHouse> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM SchoolHouse e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<SchoolHouse> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM SchoolHouse e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<SchoolHouse> findByIsActive(String isActive);
}
