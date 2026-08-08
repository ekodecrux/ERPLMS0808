package com.erp.repository;

import com.erp.entity.FeeGroupType;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface FeeGroupTypeRepository extends JpaRepository<FeeGroupType, Long>, JpaSpecificationExecutor<FeeGroupType> {

    @Query("SELECT e FROM FeeGroupType e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<FeeGroupType> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM FeeGroupType e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<FeeGroupType> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM FeeGroupType e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<FeeGroupType> findByIsActive(String isActive);
}
