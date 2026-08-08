package com.erp.entity;

import jakarta.persistence.*;
import lombok.Data;
import lombok.EqualsAndHashCode;
import java.time.LocalDate;

@Data
@EqualsAndHashCode(callSuper = true)
@Entity
@Table(name = "online_admission")
public class OnlineAdmission extends BaseEntity {
    private String firstname;
    private String middlename;
    private String lastname;
    private String gender;
    private String email;
    private String mobile;
    private String address;
    private String fatherName;
    private String fatherPhone;
    private String motherName;
    private String motherPhone;
    private String status;
    @Column(name = "class_id")
    private Long classId;
    @Column(name = "section_id")
    private Long sectionId;
    @Column(name = "session_id")
    private Long sessionId;
    private LocalDate dob;
}
