package com.erp.repository;

import com.erp.entity.OnlineExam;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface OnlineExamRepository extends JpaRepository<OnlineExam, Long>, JpaSpecificationExecutor<OnlineExam> {

    @Query("SELECT e FROM OnlineExam e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<OnlineExam> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM OnlineExam e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<OnlineExam> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM OnlineExam e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<OnlineExam> findByIsActive(String isActive);
}
