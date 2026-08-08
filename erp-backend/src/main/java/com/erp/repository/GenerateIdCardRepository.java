package com.erp.repository;

import com.erp.entity.GenerateIdCard;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface GenerateIdCardRepository extends JpaRepository<GenerateIdCard, Long>, JpaSpecificationExecutor<GenerateIdCard> {

    @Query("SELECT e FROM GenerateIdCard e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<GenerateIdCard> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM GenerateIdCard e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<GenerateIdCard> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM GenerateIdCard e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<GenerateIdCard> findByIsActive(String isActive);
}
