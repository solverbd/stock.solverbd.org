package com.solverbd.billchallan.finance;

import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;

import java.math.BigDecimal;
import java.time.LocalDate;
import java.util.List;
import java.util.Optional;

public interface MoneyReceiptRepository extends JpaRepository<MoneyReceipt, Long> {

    @Query("""
            select r from MoneyReceipt r join fetch r.party p left join fetch r.authorizedBy
            where r.id = :id
            """)
    Optional<MoneyReceipt> findDetailedById(@Param("id") Long id);

    @Query(value = """
            select r from MoneyReceipt r join fetch r.party p left join fetch r.authorizedBy
            where (:search is null or lower(r.receiptNo) like lower(concat('%', :search, '%'))
                or lower(p.name) like lower(concat('%', :search, '%'))
                or lower(coalesce(r.referenceNo,'')) like lower(concat('%', :search, '%')))
            and (:partyId is null or p.id = :partyId)
            and (:method is null or r.paymentMethod = :method)
            and (:from is null or r.receiptDate >= :from)
            and (:to is null or r.receiptDate <= :to)
            order by r.id desc
            """,
            countQuery = """
            select count(r) from MoneyReceipt r join r.party p
            where (:search is null or lower(r.receiptNo) like lower(concat('%', :search, '%'))
                or lower(p.name) like lower(concat('%', :search, '%'))
                or lower(coalesce(r.referenceNo,'')) like lower(concat('%', :search, '%')))
            and (:partyId is null or p.id = :partyId)
            and (:method is null or r.paymentMethod = :method)
            and (:from is null or r.receiptDate >= :from)
            and (:to is null or r.receiptDate <= :to)
            """)
    Page<MoneyReceipt> search(@Param("search") String search, @Param("partyId") Long partyId,
                              @Param("method") String method, @Param("from") LocalDate from,
                              @Param("to") LocalDate to, Pageable pageable);

    @Query("select coalesce(sum(r.amount), 0) from MoneyReceipt r where r.isActive = true and r.receiptDate between :from and :to")
    BigDecimal sumBetween(@Param("from") LocalDate from, @Param("to") LocalDate to);

    @Query("select r from MoneyReceipt r join fetch r.party p where r.isActive = true and r.receiptDate between :from and :to order by r.receiptDate asc, r.id asc")
    List<MoneyReceipt> findAllBetween(@Param("from") LocalDate from, @Param("to") LocalDate to);

    @Query("select r from MoneyReceipt r join fetch r.party p where r.isActive = true order by r.id desc")
    List<MoneyReceipt> findRecent(Pageable pageable);
}
