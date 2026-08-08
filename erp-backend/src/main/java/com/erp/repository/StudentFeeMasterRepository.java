package com.erp.repository;

import com.erp.entity.StudentFeeMaster;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface StudentFeeMasterRepository extends JpaRepository<StudentFeeMaster, Long>, JpaSpecificationExecutor<StudentFeeMaster> {

    @Query("SELECT e FROM StudentFeeMaster e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<StudentFeeMaster> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM StudentFeeMaster e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<StudentFeeMaster> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM StudentFeeMaster e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<StudentFeeMaster> findByIsActive(String isActive);
}
