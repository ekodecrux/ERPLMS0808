package com.erp.config;

import lombok.extern.slf4j.Slf4j;
import org.springframework.context.annotation.Configuration;
import org.springframework.web.filter.OncePerRequestFilter;
import jakarta.servlet.FilterChain;
import jakarta.servlet.ServletException;
import jakarta.servlet.http.HttpServletRequest;
import jakarta.servlet.http.HttpServletResponse;
import java.io.IOException;
import java.util.concurrent.ConcurrentHashMap;
import java.util.concurrent.atomic.AtomicInteger;

@Configuration
@Slf4j
public class RateLimitConfig extends OncePerRequestFilter {

    private static final int MAX_REQUESTS = 1000;
    private static final long WINDOW_MS = 60000; // 1 minute

    private final ConcurrentHashMap<String, RequestCount> rateLimitMap = new ConcurrentHashMap<>();

    private static class RequestCount {
        AtomicInteger count = new AtomicInteger(0);
        long windowStart = System.currentTimeMillis();
    }

    @Override
    protected boolean shouldNotFilter(HttpServletRequest request) {
        return "OPTIONS".equalsIgnoreCase(request.getMethod());
    }

    @Override
    protected void doFilterInternal(HttpServletRequest request, HttpServletResponse response,
                                    FilterChain filterChain) throws ServletException, IOException {
        String clientIp = request.getRemoteAddr();
        long now = System.currentTimeMillis();
        
        RequestCount rc = rateLimitMap.computeIfAbsent(clientIp, k -> new RequestCount());
        
        if (now - rc.windowStart > WINDOW_MS) {
            rc.count.set(0);
            rc.windowStart = now;
        }
        
        if (rc.count.incrementAndGet() > MAX_REQUESTS) {
            response.setStatus(429);
            response.setContentType("application/json");
            response.getWriter().write("{\"error\":\"Too many requests\"}");
            return;
        }
        
        filterChain.doFilter(request, response);
    }
}
