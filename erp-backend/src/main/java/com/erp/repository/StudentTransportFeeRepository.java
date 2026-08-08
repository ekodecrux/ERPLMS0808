package com.erp.repository;

import com.erp.entity.StudentTransportFee;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface StudentTransportFeeRepository extends JpaRepository<StudentTransportFee, Long>, JpaSpecificationExecutor<StudentTransportFee> {

    @Query("SELECT e FROM StudentTransportFee e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<StudentTransportFee> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM StudentTransportFee e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<StudentTransportFee> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM StudentTransportFee e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<StudentTransportFee> findByIsActive(String isActive);
}
