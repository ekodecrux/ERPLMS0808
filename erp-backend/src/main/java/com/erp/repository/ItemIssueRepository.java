package com.erp.repository;

import com.erp.entity.ItemIssue;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface ItemIssueRepository extends JpaRepository<ItemIssue, Long>, JpaSpecificationExecutor<ItemIssue> {

    @Query("SELECT e FROM ItemIssue e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<ItemIssue> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM ItemIssue e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<ItemIssue> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM ItemIssue e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<ItemIssue> findByIsActive(String isActive);
}
