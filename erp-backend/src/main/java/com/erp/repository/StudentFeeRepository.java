package com.erp.repository;

import com.erp.entity.StudentFee;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface StudentFeeRepository extends JpaRepository<StudentFee, Long>, JpaSpecificationExecutor<StudentFee> {

    @Query("SELECT e FROM StudentFee e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<StudentFee> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM StudentFee e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<StudentFee> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM StudentFee e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<StudentFee> findByIsActive(String isActive);
}
