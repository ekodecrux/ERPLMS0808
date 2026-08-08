package com.erp.repository;

import com.erp.entity.StudentIdCard;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface StudentIdCardRepository extends JpaRepository<StudentIdCard, Long>, JpaSpecificationExecutor<StudentIdCard> {

    @Query("SELECT e FROM StudentIdCard e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<StudentIdCard> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM StudentIdCard e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<StudentIdCard> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM StudentIdCard e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<StudentIdCard> findByIsActive(String isActive);
}
