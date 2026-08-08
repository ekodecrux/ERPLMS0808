package com.erp.repository;

import com.erp.entity.Accountant;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface AccountantRepository extends JpaRepository<Accountant, Long>, JpaSpecificationExecutor<Accountant> {

    @Query("SELECT e FROM Accountant e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<Accountant> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM Accountant e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<Accountant> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM Accountant e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<Accountant> findByIsActive(String isActive);
}
