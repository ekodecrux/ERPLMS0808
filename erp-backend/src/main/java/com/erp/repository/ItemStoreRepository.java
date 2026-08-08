package com.erp.repository;

import com.erp.entity.ItemStore;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface ItemStoreRepository extends JpaRepository<ItemStore, Long>, JpaSpecificationExecutor<ItemStore> {

    @Query("SELECT e FROM ItemStore e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<ItemStore> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM ItemStore e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<ItemStore> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM ItemStore e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<ItemStore> findByIsActive(String isActive);
}
