package com.erp.repository;

import com.erp.entity.Student;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface StudentRepository extends JpaRepository<Student, Long>, JpaSpecificationExecutor<Student> {
    @Query("SELECT e FROM Student e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<Student> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM Student e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<Student> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM Student e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<Student> findByIsActive(String isActive);

    @Query(value = "SELECT s.* FROM students s JOIN student_session ss ON s.id = ss.student_id WHERE ss.class_id = :classId AND ss.section_id = :sectionId AND s.school_id = :schoolId AND s.is_active = 'yes'", nativeQuery = true)
    List<Student> findByClassIdAndSectionIdAndSchoolId(@Param("classId") Long classId, @Param("sectionId") Long sectionId, @Param("schoolId") Long schoolId);
}
