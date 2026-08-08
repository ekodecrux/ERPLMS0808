package com.erp.repository;

import com.erp.entity.IpRestriction;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface IpRestrictionRepository extends JpaRepository<IpRestriction, Long>, JpaSpecificationExecutor<IpRestriction> {

    @Query("SELECT e FROM IpRestriction e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<IpRestriction> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM IpRestriction e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<IpRestriction> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM IpRestriction e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<IpRestriction> findByIsActive(String isActive);
}
