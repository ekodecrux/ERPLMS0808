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
@Table(name = "book")
@NamedEntityGraph(name = "Book.all", attributeNodes = {})
public class Book extends BaseEntity {


    @Column(name = "book_title")
    private String bookTitle;

    @Column(name = "book_no")
    private String bookNo;

    @Column(name = "isbn_no")
    private String isbnNo;

    @Column(name = "author")
    private String author;

    @Column(name = "subject")
    private String subject;

    @Column(name = "rack_no")
    private String rackNo;

    @Column(name = "date_of_acquisition")
    private LocalDate dateOfAcquisition;

    @Column(name = "source")
    private String source;

    @Column(name = "publisher")
    private String publisher;

    @Column(name = "quantity")
    private Integer quantity;

    @Column(name = "description")
    private String description;

    @Column(name = "is_active")
    private String isActive;

    // Standard getters/setters via Lombok @Data
    // school_id, is_active, created_at, updated_at inherited from BaseEntity

    public static final String TABLE_NAME = "book";
}
