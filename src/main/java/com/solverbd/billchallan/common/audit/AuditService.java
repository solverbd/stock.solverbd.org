package com.solverbd.billchallan.common.audit;

import org.springframework.security.core.Authentication;
import org.springframework.security.core.context.SecurityContextHolder;
import org.springframework.stereotype.Service;

import java.time.LocalDateTime;

@Service
public class AuditService {

    private final AuditEventRepository repository;

    public AuditService(AuditEventRepository repository) {
        this.repository = repository;
    }

    public void record(String entityType, Long entityId, String referenceNo, String action, String details) {
        AuditEvent event = new AuditEvent();
        event.setEntityType(entityType);
        event.setEntityId(entityId);
        event.setReferenceNo(referenceNo);
        event.setAction(action);
        event.setPerformedBy(currentUsername());
        event.setDetails(details != null && details.length() > 500 ? details.substring(0, 500) : details);
        event.setCreatedAt(LocalDateTime.now());
        repository.save(event);
    }

    private String currentUsername() {
        Authentication auth = SecurityContextHolder.getContext().getAuthentication();
        if (auth == null || !auth.isAuthenticated() || "anonymousUser".equals(auth.getPrincipal())) {
            return "system";
        }
        return auth.getName();
    }
}
