package com.erp.repository;

import com.erp.entity.RoutePickupPoint;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface RoutePickupPointRepository extends JpaRepository<RoutePickupPoint, Long>, JpaSpecificationExecutor<RoutePickupPoint> {

    @Query("SELECT e FROM RoutePickupPoint e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<RoutePickupPoint> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM RoutePickupPoint e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<RoutePickupPoint> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM RoutePickupPoint e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<RoutePickupPoint> findByIsActive(String isActive);
}
