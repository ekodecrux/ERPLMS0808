package com.erp.repository;

import com.erp.entity.ComplaintType;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface ComplaintTypeRepository extends JpaRepository<ComplaintType, Long>, JpaSpecificationExecutor<ComplaintType> {

    @Query("SELECT e FROM ComplaintType e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<ComplaintType> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM ComplaintType e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<ComplaintType> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM ComplaintType e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<ComplaintType> findByIsActive(String isActive);
}
