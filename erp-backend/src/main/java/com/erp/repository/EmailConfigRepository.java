package com.erp.repository;

import com.erp.entity.EmailConfig;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface EmailConfigRepository extends JpaRepository<EmailConfig, Long>, JpaSpecificationExecutor<EmailConfig> {

    @Query("SELECT e FROM EmailConfig e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<EmailConfig> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM EmailConfig e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<EmailConfig> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM EmailConfig e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<EmailConfig> findByIsActive(String isActive);
}
