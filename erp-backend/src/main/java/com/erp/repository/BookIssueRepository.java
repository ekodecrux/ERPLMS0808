package com.erp.repository;

import com.erp.entity.BookIssue;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface BookIssueRepository extends JpaRepository<BookIssue, Long>, JpaSpecificationExecutor<BookIssue> {

    @Query("SELECT e FROM BookIssue e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<BookIssue> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM BookIssue e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<BookIssue> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM BookIssue e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<BookIssue> findByIsActive(String isActive);
}
