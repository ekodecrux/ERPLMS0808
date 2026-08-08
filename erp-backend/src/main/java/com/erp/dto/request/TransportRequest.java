package com.erp.dto.request;

import jakarta.validation.constraints.NotBlank;
import jakarta.validation.constraints.NotNull;
import lombok.Data;

@Data
public class TransportRequest {
    private Long studentId;
    private Long routeId;
    private Long vehicleRouteId;
    private Long sessionId;
    private String fare;
    private String status;
}
