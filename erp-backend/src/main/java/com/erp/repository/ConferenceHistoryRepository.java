package com.erp.repository;

import com.erp.entity.ConferenceHistory;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface ConferenceHistoryRepository extends JpaRepository<ConferenceHistory, Long>, JpaSpecificationExecutor<ConferenceHistory> {

    @Query("SELECT e FROM ConferenceHistory e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<ConferenceHistory> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM ConferenceHistory e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<ConferenceHistory> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM ConferenceHistory e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<ConferenceHistory> findByIsActive(String isActive);
}
