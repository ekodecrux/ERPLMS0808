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
@Table(name = "expenses")
public class Expense extends BaseEntity {
    @Column(name = "description")
    private String description;
    
    @Column(name = "amount")
    private BigDecimal amount;
    
    @Column(name = "expense_date")
    private LocalDate expenseDate;
    
    @Column(name = "category")
    private String category;
    
    @Column(name = "notes")
    private String notes;
}
