package com.erp.repository;

import com.erp.entity.GMeetHistory;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface GMeetHistoryRepository extends JpaRepository<GMeetHistory, Long>, JpaSpecificationExecutor<GMeetHistory> {

    @Query("SELECT e FROM GMeetHistory e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<GMeetHistory> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM GMeetHistory e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<GMeetHistory> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM GMeetHistory e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<GMeetHistory> findByIsActive(String isActive);
}
