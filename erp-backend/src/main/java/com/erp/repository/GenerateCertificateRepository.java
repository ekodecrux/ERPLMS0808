package com.erp.repository;

import com.erp.entity.GenerateCertificate;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface GenerateCertificateRepository extends JpaRepository<GenerateCertificate, Long>, JpaSpecificationExecutor<GenerateCertificate> {

    @Query("SELECT e FROM GenerateCertificate e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<GenerateCertificate> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM GenerateCertificate e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<GenerateCertificate> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM GenerateCertificate e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<GenerateCertificate> findByIsActive(String isActive);
}
