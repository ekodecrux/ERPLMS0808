package com.erp.repository;

import com.erp.entity.Mark;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface MarkRepository extends JpaRepository<Mark, Long>, JpaSpecificationExecutor<Mark> {

    @Query("SELECT e FROM Mark e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<Mark> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM Mark e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<Mark> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM Mark e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<Mark> findByIsActive(String isActive);
}
