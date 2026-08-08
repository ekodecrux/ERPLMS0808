package com.erp.repository;

import com.erp.entity.Sync;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface SyncRepository extends JpaRepository<Sync, Long>, JpaSpecificationExecutor<Sync> {

    @Query("SELECT e FROM Sync e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<Sync> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM Sync e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<Sync> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM Sync e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<Sync> findByIsActive(String isActive);
}
