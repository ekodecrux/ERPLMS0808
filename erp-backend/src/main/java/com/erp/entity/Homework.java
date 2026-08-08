package com.erp.entity;

import jakarta.persistence.*;
import lombok.AllArgsConstructor;
import lombok.Data;
import lombok.NoArgsConstructor;
import lombok.EqualsAndHashCode;
import java.time.LocalDate;

@Data
@NoArgsConstructor
@AllArgsConstructor
@EqualsAndHashCode(callSuper = true)
@Entity
@Table(name = "homework")
public class Homework extends BaseEntity {
    @Column(name = "title")
    private String title;
    
    @Column(name = "description")
    private String description;
    
    @Column(name = "class_id")
    private Long classId;
    
    @Column(name = "subject_id")
    private Long subjectId;
    
    @Column(name = "due_date")
    private LocalDate dueDate;
    
    @Column(name = "assigned_date")
    private LocalDate assignedDate;
}
