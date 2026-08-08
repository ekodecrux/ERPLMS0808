package com.erp.repository;

import com.erp.entity.VehicleRoute;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface VehicleRouteRepository extends JpaRepository<VehicleRoute, Long>, JpaSpecificationExecutor<VehicleRoute> {

    @Query("SELECT e FROM VehicleRoute e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<VehicleRoute> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM VehicleRoute e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<VehicleRoute> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM VehicleRoute e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<VehicleRoute> findByIsActive(String isActive);
}
