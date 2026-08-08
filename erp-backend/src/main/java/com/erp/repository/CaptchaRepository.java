package com.erp.repository;

import com.erp.entity.Captcha;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface CaptchaRepository extends JpaRepository<Captcha, Long>, JpaSpecificationExecutor<Captcha> {

    @Query("SELECT e FROM Captcha e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<Captcha> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM Captcha e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<Captcha> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM Captcha e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<Captcha> findByIsActive(String isActive);
}
