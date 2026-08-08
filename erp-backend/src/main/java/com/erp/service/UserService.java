package com.erp.service;

import com.erp.entity.User;
import com.erp.exception.ResourceNotFoundException;
import com.erp.repository.UserRepository;
import com.erp.tenant.TenantContext;
import lombok.RequiredArgsConstructor;
import lombok.extern.slf4j.Slf4j;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.security.crypto.password.PasswordEncoder;
import org.springframework.security.core.userdetails.UserDetails;
import org.springframework.security.core.userdetails.UserDetailsService;
import org.springframework.security.core.userdetails.UsernameNotFoundException;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;
import java.util.List;
import java.util.Optional;

@Service
@RequiredArgsConstructor
@Slf4j
public class UserService implements UserDetailsService {

    private final UserRepository userRepository;
    private final PasswordEncoder passwordEncoder;

    @Transactional(readOnly = true)
    public List<User> getAll() {
        Long schoolId = getSchoolId();
        return userRepository.findBySchoolId(schoolId);
    }

    @Transactional(readOnly = true)
    public Page<User> getAll(Pageable pageable) {
        Long schoolId = getSchoolId();
        return userRepository.findAll((root, query, cb) -> {
            query.where(cb.and(
                cb.equal(root.get("schoolId"), schoolId),
                cb.equal(root.get("isActive"), "yes")
            ));
            return null;
        }, pageable);
    }

    @Transactional(readOnly = true)
    public Optional<User> getById(Long id) {
        Long schoolId = getSchoolId();
        return userRepository.findByIdAndSchoolId(id, schoolId);
    }

    @Transactional(readOnly = true)
    public Optional<User> getByUsername(String username) {
        return userRepository.findByUsername(username);
    }

    @Override
    public UserDetails loadUserByUsername(String username) throws UsernameNotFoundException {
        User user = userRepository.findByUsername(username)
                .orElseThrow(() -> new UsernameNotFoundException("User not found: " + username));
        return org.springframework.security.core.userdetails.User.builder()
                .username(user.getUsername())
                .password(user.getPassword())
                .roles(user.getRole() != null ? user.getRole() : "USER")
                .build();
    }


    @Transactional
    public User create(User entity) {
        entity.setSchoolId(getSchoolId());
        entity.setPassword(passwordEncoder.encode(entity.getPassword()));
        entity.setIsActive("yes");
        return userRepository.save(entity);
    }

    @Transactional
    public User update(Long id, User entity) {
        User existing = userRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("User", "id", id));
        entity.setId(id);
        entity.setSchoolId(existing.getSchoolId());
        if (entity.getPassword() != null && !entity.getPassword().isEmpty()) {
            entity.setPassword(passwordEncoder.encode(entity.getPassword()));
        } else {
            entity.setPassword(existing.getPassword());
        }
        return userRepository.save(entity);
    }

    @Transactional
    public void delete(Long id) {
        User entity = userRepository.findByIdAndSchoolId(id, getSchoolId())
                .orElseThrow(() -> new ResourceNotFoundException("User", "id", id));
        entity.setIsActive("no");
        userRepository.save(entity);
    }

    @Transactional(readOnly = true)
    public long count() {
        return userRepository.countBySchoolId(getSchoolId());
    }

    @Transactional
    public void resetPassword(String username, String newPassword) {
        userRepository.findByUsername(username).ifPresent(user -> {
            user.setPassword(passwordEncoder.encode(newPassword));
            userRepository.save(user);
        });
    }

    @Transactional
    public void sendPasswordResetEmail(String email) {
        log.info("Password reset email sent to: {}", email);
        // In production, send actual email
    }

    public String encodePassword(String rawPassword) {
        return passwordEncoder.encode(rawPassword);
    }

    private Long getSchoolId() {
        String tenantId = TenantContext.getTenantId();
        if (tenantId == null || tenantId.isEmpty()) {
            return 1L;
        }
        try {
            return Long.parseLong(tenantId);
        } catch (NumberFormatException e) {
            return 1L;
        }
    }
}
