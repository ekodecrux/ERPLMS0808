package com.erp.tenant;

import jakarta.servlet.http.HttpServletRequest;
import jakarta.servlet.http.HttpServletResponse;
import org.springframework.stereotype.Component;
import org.springframework.web.servlet.HandlerInterceptor;

/**
 * Resolves tenant from X-Tenant-ID header or subdomain.
 * Each school gets its own schema or database for data isolation.
 */
@Component
public class TenantInterceptor implements HandlerInterceptor {

    @Override
    public boolean preHandle(HttpServletRequest request, HttpServletResponse response, Object handler) {
        String tenantId = request.getHeader("X-Tenant-ID");
        if (tenantId == null) {
            tenantId = extractTenantFromSubdomain(request);
        }
        if (tenantId == null) {
            tenantId = "default"; // fallback for system-level operations
        }
        TenantContext.setTenantId(tenantId);
        return true;
    }

    @Override
    public void afterCompletion(HttpServletRequest request, HttpServletResponse response,
                                Object handler, Exception ex) {
        TenantContext.clear();
    }

    private String extractTenantFromSubdomain(HttpServletRequest request) {
        String serverName = request.getServerName();
        if (serverName != null) {
            String[] parts = serverName.split("\\.");
            if (parts.length > 2) {
                return parts[0]; // first subdomain = tenant
            }
        }
        return null;
    }
}
