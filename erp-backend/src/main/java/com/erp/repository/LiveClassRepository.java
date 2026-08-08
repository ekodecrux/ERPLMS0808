package com.erp.repository;

import com.erp.entity.LiveClass;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.stereotype.Repository;
import java.util.List;

@Repository
public interface LiveClassRepository extends JpaRepository<LiveClass, Long> {
    List<LiveClass> findBySchoolId(Long schoolId);
    List<LiveClass> findBySchoolIdAndClassIdAndSectionId(Long schoolId, Long classId, Long sectionId);
    List<LiveClass> findBySchoolIdAndStaffId(Long schoolId, Long staffId);
}
