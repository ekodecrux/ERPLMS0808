package com.erp.repository;

import com.erp.entity.TeacherSubject;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface TeacherSubjectRepository extends JpaRepository<TeacherSubject, Long>, JpaSpecificationExecutor<TeacherSubject> {

    @Query("SELECT e FROM TeacherSubject e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<TeacherSubject> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM TeacherSubject e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<TeacherSubject> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM TeacherSubject e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<TeacherSubject> findByIsActive(String isActive);
}
