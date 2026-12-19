package com.solverbd.billchallan.common.audit;

import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;

public interface AuditEventRepository extends JpaRepository<AuditEvent, Long> {

    @Query("""
            select a from AuditEvent a
            where (:search is null or lower(coalesce(a.referenceNo,'')) like lower(concat('%', :search, '%'))
                or lower(coalesce(a.entityType,'')) like lower(concat('%', :search, '%'))
                or lower(coalesce(a.performedBy,'')) like lower(concat('%', :search, '%')))
            """)
    Page<AuditEvent> search(@Param("search") String search, Pageable pageable);
}
