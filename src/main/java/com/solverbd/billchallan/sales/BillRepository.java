package com.solverbd.billchallan.sales;

import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;

import java.math.BigDecimal;
import java.time.LocalDate;
import java.util.List;
import java.util.Optional;

public interface BillRepository extends JpaRepository<Bill, Long> {

    @Query("""
            select b from Bill b join fetch b.party p
            left join fetch b.workOrder
            left join fetch b.quotation
            left join fetch b.authorizedBy
            where b.id = :id
            """)
    Optional<Bill> findDetailedById(@Param("id") Long id);

    @Query("select b from Bill b join fetch b.party p left join fetch b.authorizedBy where b.id = :id")
    Optional<Bill> findWithPartyById(@Param("id") Long id);

    @Query(value = """
            select b from Bill b join fetch b.party p left join fetch b.authorizedBy
            where (:search is null or lower(b.billNo) like lower(concat('%', :search, '%'))
                or lower(p.name) like lower(concat('%', :search, '%')))
            and (:partyId is null or p.id = :partyId)
            and (:status is null or b.status = :status)
            and (:from is null or b.billDate >= :from)
            and (:to is null or b.billDate <= :to)
            order by b.id desc
            """,
            countQuery = """
            select count(b) from Bill b join b.party p
            where (:search is null or lower(b.billNo) like lower(concat('%', :search, '%'))
                or lower(p.name) like lower(concat('%', :search, '%')))
            and (:partyId is null or p.id = :partyId)
            and (:status is null or b.status = :status)
            and (:from is null or b.billDate >= :from)
            and (:to is null or b.billDate <= :to)
            """)
    Page<Bill> search(@Param("search") String search, @Param("partyId") Long partyId,
                      @Param("status") String status, @Param("from") LocalDate from,
                      @Param("to") LocalDate to, Pageable pageable);

    @Query("""
            select b from Bill b join fetch b.party p
            where p.id = :partyId and b.dueAmount > 0 and b.isActive = true
            order by b.billDate asc, b.id asc
            """)
    List<Bill> findDueByParty(@Param("partyId") Long partyId);

    @Query("select count(b) from Bill b where b.workOrder.id = :workOrderId")
    long countByWorkOrderId(@Param("workOrderId") Long workOrderId);

    @Query("select count(b) from Bill b where b.isActive = true")
    long countActive();

    @Query("select coalesce(sum(b.dueAmount), 0) from Bill b where b.isActive = true and b.dueAmount > 0")
    BigDecimal totalDue();

    @Query("select coalesce(sum(b.totalAmount), 0) from Bill b where b.isActive = true and b.billDate between :from and :to")
    BigDecimal sumTotalBetween(@Param("from") LocalDate from, @Param("to") LocalDate to);

    @Query("select coalesce(sum(b.dueAmount), 0) from Bill b where b.isActive = true and b.billDate between :from and :to")
    BigDecimal sumDueBetween(@Param("from") LocalDate from, @Param("to") LocalDate to);

    @Query("select coalesce(sum(b.vatAmount), 0) from Bill b where b.isActive = true and b.billDate between :from and :to")
    BigDecimal sumVatBetween(@Param("from") LocalDate from, @Param("to") LocalDate to);

    @Query("select coalesce(sum(b.aitAmount), 0) from Bill b where b.isActive = true and b.billDate between :from and :to")
    BigDecimal sumAitBetween(@Param("from") LocalDate from, @Param("to") LocalDate to);

    @Query("select b from Bill b join fetch b.party p where b.isActive = true and b.billDate between :from and :to order by b.billDate asc, b.id asc")
    List<Bill> findAllBetween(@Param("from") LocalDate from, @Param("to") LocalDate to);

    @Query("select b from Bill b join fetch b.party p where b.isActive = true and b.dueAmount > 0 order by b.billDate asc")
    List<Bill> findAllPending();

    @Query(value = """
            select b from Bill b join fetch b.party p
            where b.isActive = true and b.dueAmount > 0
            and (:partyId is null or p.id = :partyId)
            and (:before is null or b.billDate <= :before)
            order by b.billDate asc, b.id asc
            """)
    List<Bill> findPendingFiltered(@Param("partyId") Long partyId, @Param("before") LocalDate before);

    @Query("select b from Bill b join fetch b.party p where b.isActive = true order by b.id desc")
    List<Bill> findRecent(Pageable pageable);
}
