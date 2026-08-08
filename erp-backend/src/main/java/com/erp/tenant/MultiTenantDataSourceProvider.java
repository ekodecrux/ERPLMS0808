package com.erp.tenant;

import com.zaxxer.hikari.HikariDataSource;
import org.springframework.beans.factory.annotation.Value;
import org.springframework.stereotype.Component;

import javax.sql.DataSource;
import java.util.Map;
import java.util.concurrent.ConcurrentHashMap;

/**
 * Provides per-tenant DataSource instances for PostgreSQL.
 * Each school (tenant) gets its own connection pool and database schema.
 * Supports 1000+ concurrent tenants with connection pooling.
 */
@Component
public class MultiTenantDataSourceProvider {

    @Value("${spring.datasource.url}")
    private String defaultUrl;

    @Value("${spring.datasource.username}")
    private String username;

    @Value("${spring.datasource.password}")
    private String password;

    private final Map<String, DataSource> tenantDataSources = new ConcurrentHashMap<>();

    public DataSource resolveDataSource(String tenantId) {
        return tenantDataSources.computeIfAbsent(tenantId, this::createDataSource);
    }

    private DataSource createDataSource(String tenantId) {
        HikariDataSource ds = new HikariDataSource();
        // Each tenant gets schema: school_{tenantId}
        String schemaUrl = defaultUrl + "?currentSchema=school_" + tenantId;
        ds.setJdbcUrl(schemaUrl);
        ds.setUsername(username);
        ds.setPassword(password);
        ds.setMaximumPoolSize(20);
        ds.setMinimumIdle(5);
        ds.setConnectionTimeout(30000);
        ds.setIdleTimeout(600000);
        ds.setMaxLifetime(1800000);
        ds.setPoolName("tenant-" + tenantId + "-pool");
        return ds;
    }
}
