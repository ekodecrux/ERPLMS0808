package com.erp.repository;

import com.erp.entity.OnlineExamQuestion;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface OnlineExamQuestionRepository extends JpaRepository<OnlineExamQuestion, Long>, JpaSpecificationExecutor<OnlineExamQuestion> {

    @Query("SELECT e FROM OnlineExamQuestion e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<OnlineExamQuestion> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM OnlineExamQuestion e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<OnlineExamQuestion> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM OnlineExamQuestion e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<OnlineExamQuestion> findByIsActive(String isActive);
}
