package com.erp.repository;

import com.erp.entity.ItemSupplier;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface ItemSupplierRepository extends JpaRepository<ItemSupplier, Long>, JpaSpecificationExecutor<ItemSupplier> {

    @Query("SELECT e FROM ItemSupplier e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<ItemSupplier> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM ItemSupplier e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<ItemSupplier> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM ItemSupplier e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<ItemSupplier> findByIsActive(String isActive);
}
