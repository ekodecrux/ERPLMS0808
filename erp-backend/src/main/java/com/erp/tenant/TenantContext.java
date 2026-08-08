package com.erp.tenant;

/**
 * ThreadLocal-based tenant context for multi-tenancy support.
 * Supports 1000+ schools by resolving tenant from HTTP header or domain.
 */
public class TenantContext {
    private static final ThreadLocal<String> currentTenant = new InheritableThreadLocal<>();

    public static void setTenantId(String tenantId) {
        currentTenant.set(tenantId);
    }

    public static String getTenantId() {
        String tid = currentTenant.get();
        return (tid != null && !tid.isEmpty()) ? tid : "1";
    }

    public static void clear() {
        currentTenant.remove();
    }
}
