package com.erp.repository;

import com.erp.entity.ExtraFeeType;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface ExtraFeeTypeRepository extends JpaRepository<ExtraFeeType, Long>, JpaSpecificationExecutor<ExtraFeeType> {

    @Query("SELECT e FROM ExtraFeeType e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<ExtraFeeType> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM ExtraFeeType e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<ExtraFeeType> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM ExtraFeeType e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<ExtraFeeType> findByIsActive(String isActive);
}
