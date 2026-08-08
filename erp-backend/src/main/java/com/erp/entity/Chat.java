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
@Table(name = "chat")
public class Chat extends BaseEntity {
    @Column(name = "user_id")
    private Long userId;
    
    @Column(name = "message", length = 4000)
    private String message;
    
    @Column(name = "is_active")
    private String isActive;
}
