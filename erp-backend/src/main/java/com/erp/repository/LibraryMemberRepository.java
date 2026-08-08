package com.erp.repository;

import com.erp.entity.LibraryMember;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.JpaSpecificationExecutor;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;
import org.springframework.stereotype.Repository;

import java.util.List;
import java.util.Optional;

@Repository
public interface LibraryMemberRepository extends JpaRepository<LibraryMember, Long>, JpaSpecificationExecutor<LibraryMember> {

    @Query("SELECT e FROM LibraryMember e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    List<LibraryMember> findBySchoolId(@Param("schoolId") Long schoolId);

    @Query("SELECT e FROM LibraryMember e WHERE e.id = :id AND e.schoolId = :schoolId AND e.isActive = 'yes'")
    Optional<LibraryMember> findByIdAndSchoolId(@Param("id") Long id, @Param("schoolId") Long schoolId);

    @Query("SELECT COUNT(e) FROM LibraryMember e WHERE e.schoolId = :schoolId AND e.isActive = 'yes'")
    long countBySchoolId(@Param("schoolId") Long schoolId);

    List<LibraryMember> findByIsActive(String isActive);
}
