package com.erp.repository;

import com.erp.entity.SubjectTimetable;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface SubjectTimetableRepository extends JpaRepository<SubjectTimetable, Long>, JpaSpecificationExecutor<SubjectTimetable> {

    @Query("SELECT e FROM SubjectTimetable e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<SubjectTimetable> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM SubjectTimetable e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<SubjectTimetable> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM SubjectTimetable e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<SubjectTimetable> findByIsActive(String isActive);
}
