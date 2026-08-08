package com.erp.entity;

import jakarta.persistence.*;
import lombok.AllArgsConstructor;
import lombok.Data;
import lombok.NoArgsConstructor;
import lombok.EqualsAndHashCode;
import java.math.BigDecimal;
import java.time.LocalDate;

@Data
@NoArgsConstructor
@AllArgsConstructor
@EqualsAndHashCode(callSuper = true)
@Entity
@Table(name = "income")
public class Income extends BaseEntity {
    @Column(name = "description")
    private String description;
    
    @Column(name = "amount")
    private BigDecimal amount;
    
    @Column(name = "income_date")
    private LocalDate incomeDate;
    
    @Column(name = "source")
    private String source;
    
    @Column(name = "notes")
    private String notes;
}
