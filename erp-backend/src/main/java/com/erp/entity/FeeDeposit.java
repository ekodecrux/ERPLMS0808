package com.erp.entity;

import jakarta.persistence.*;
import lombok.Data;
import lombok.EqualsAndHashCode;
import java.math.BigDecimal;

@Data
@EqualsAndHashCode(callSuper = true)
@Entity
@Table(name = "fee_deposits")
public class FeeDeposit extends BaseEntity {
    @Column(name = "amount")
    private BigDecimal amount;
    @Column(name = "payment_mode")
    private String paymentMode;
    @Column(name = "remarks")
    private String remarks;
    @Column(name = "transaction_id")
    private String transactionId;
    @Column(name = "fee_master_id")
    private Long feeMasterId;
    @Column(name = "student_id")
    private Long studentId;
}
