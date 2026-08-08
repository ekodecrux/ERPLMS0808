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
@Table(name = "library")
public class Library extends BaseEntity {
    @Column(name = "title")
    private String title;
    
    @Column(name = "author")
    private String author;
    
    @Column(name = "isbn")
    private String isbn;
    
    @Column(name = "category")
    private String category;
    
    @Column(name = "quantity")
    private Integer quantity;
    
    @Column(name = "available_copies")
    private Integer availableCopies;
}
