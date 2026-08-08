package com.erp.repository;

import com.erp.entity.OnlineAdmission;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;
import java.util.List;
import java.util.Optional;

@Repository
public interface OnlineAdmissionRepository extends JpaRepository<OnlineAdmission, Long> {
    @Query("SELECT o FROM OnlineAdmission o WHERE o.schoolId = :schoolId AND o.isActive = 'yes'")
    List<OnlineAdmission> findBySchoolId(@Param("schoolId") Long schoolId);
    
    @Query("SELECT o FROM OnlineAdmission o WHERE o.id = :id AND o.schoolId = :schoolId AND o.isActive = 'yes'")
    Optional<OnlineAdmission> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);
    
    long countBySchoolId(@Param("schoolId") Long schoolId);
    
    List<OnlineAdmission> findByStatus(String status);
}
