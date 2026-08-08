package com.erp.repository;

import com.erp.entity.OnlineStudent;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface OnlineStudentRepository extends JpaRepository<OnlineStudent, Long>, JpaSpecificationExecutor<OnlineStudent> {

    @Query("SELECT e FROM OnlineStudent e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<OnlineStudent> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM OnlineStudent e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<OnlineStudent> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM OnlineStudent e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<OnlineStudent> findByIsActive(String isActive);
}
