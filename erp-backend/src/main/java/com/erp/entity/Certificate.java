package com.erp.entity;

import jakarta.persistence.*;
import lombok.AllArgsConstructor;
import lombok.Data;
import lombok.NoArgsConstructor;
import lombok.EqualsAndHashCode;

@Data
@NoArgsConstructor
@AllArgsConstructor
@EqualsAndHashCode(callSuper = true)
@Entity
@Table(name = "certificates")
public class Certificate extends BaseEntity {
    @Column(name = "student_id")
    private Long studentId;
    
    @Column(name = "certificate_type")
    private String certificateType;
    
    @Column(name = "issue_date")
    private String issueDate;
    
    @Column(name = "certificate_number")
    private String certificateNumber;
    
    @Column(name = "description")
    private String description;
}
