package com.erp.repository;

import com.erp.entity.Notification;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;
import java.time.LocalDateTime;
import java.util.List;
import java.util.Optional;

@Repository
public interface NotificationRepository extends JpaRepository<Notification, Long>, JpaSpecificationExecutor<Notification> {
    @Query("SELECT e FROM Notification e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<Notification> findBySchoolId(@Param("schoolId") Long schoolId);
    
    @Query("SELECT e FROM Notification e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<Notification> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);
    
    @Query("SELECT COUNT(e) FROM Notification e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);
    
    List<Notification> findByCreatedAtBefore(LocalDateTime cutoff);
    List<Notification> findByIsActive(String isActive);
}
