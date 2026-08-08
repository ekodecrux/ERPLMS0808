package com.erp.repository;

import com.erp.entity.StudentEditField;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface StudentEditFieldRepository extends JpaRepository<StudentEditField, Long>, JpaSpecificationExecutor<StudentEditField> {

    @Query("SELECT e FROM StudentEditField e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<StudentEditField> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM StudentEditField e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<StudentEditField> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM StudentEditField e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<StudentEditField> findByIsActive(String isActive);
}
