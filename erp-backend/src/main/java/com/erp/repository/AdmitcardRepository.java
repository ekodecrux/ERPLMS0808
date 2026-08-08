package com.erp.repository;

import com.erp.entity.Admitcard;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface AdmitcardRepository extends JpaRepository<Admitcard, Long>, JpaSpecificationExecutor<Admitcard> {

    @Query("SELECT e FROM Admitcard e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<Admitcard> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM Admitcard e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<Admitcard> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM Admitcard e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<Admitcard> findByIsActive(String isActive);
}
