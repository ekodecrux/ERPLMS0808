package com.erp.repository;

import com.erp.entity.ExamSubject;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface ExamSubjectRepository extends JpaRepository<ExamSubject, Long>, JpaSpecificationExecutor<ExamSubject> {

    @Query("SELECT e FROM ExamSubject e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<ExamSubject> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM ExamSubject e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<ExamSubject> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM ExamSubject e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<ExamSubject> findByIsActive(String isActive);
}
