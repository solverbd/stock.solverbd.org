package com.solverbd.billchallan.sales;

import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;

import java.util.List;
import java.util.Optional;

public interface WorkOrderRepository extends JpaRepository<WorkOrder, Long> {

    @Query("select w from WorkOrder w join fetch w.party p left join fetch w.authorizedBy where w.id = :id")
    Optional<WorkOrder> findDetailedById(@Param("id") Long id);

    @Query("select w from WorkOrder w join fetch w.party p where p.id = :partyId and w.status = 'OPEN' order by w.id desc")
    List<WorkOrder> findOpenByParty(@Param("partyId") Long partyId);

    @Query(value = """
            select w from WorkOrder w join fetch w.party p left join fetch w.authorizedBy
            where (:search is null or lower(w.workOrderNo) like lower(concat('%', :search, '%'))
                or lower(w.title) like lower(concat('%', :search, '%'))
                or lower(p.name) like lower(concat('%', :search, '%')))
            and (:partyId is null or p.id = :partyId)
            and (:status is null or w.status = :status)
            and (:from is null or w.workOrderDate >= :from)
            and (:to is null or w.workOrderDate <= :to)
            order by w.id desc
            """,
            countQuery = """
            select count(w) from WorkOrder w join w.party p
            where (:search is null or lower(w.workOrderNo) like lower(concat('%', :search, '%'))
                or lower(w.title) like lower(concat('%', :search, '%'))
                or lower(p.name) like lower(concat('%', :search, '%')))
            and (:partyId is null or p.id = :partyId)
            and (:status is null or w.status = :status)
            and (:from is null or w.workOrderDate >= :from)
            and (:to is null or w.workOrderDate <= :to)
            """)
    Page<WorkOrder> search(@Param("search") String search, @Param("partyId") Long partyId,
                           @Param("status") String status, @Param("from") java.time.LocalDate from,
                           @Param("to") java.time.LocalDate to, Pageable pageable);
}
