package com.erp.repository;

import com.erp.entity.ClassTeacher;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface ClassTeacherRepository extends JpaRepository<ClassTeacher, Long>, JpaSpecificationExecutor<ClassTeacher> {

    @Query("SELECT e FROM ClassTeacher e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<ClassTeacher> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM ClassTeacher e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<ClassTeacher> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM ClassTeacher e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<ClassTeacher> findByIsActive(String isActive);
}
