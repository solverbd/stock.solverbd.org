package com.solverbd.billchallan.quotation;

import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;

import java.time.LocalDate;
import java.util.Optional;

public interface QuotationRepository extends JpaRepository<Quotation, Long> {

    @Query("""
            select q from Quotation q join fetch q.party p left join fetch q.authorizedBy
            where q.id = :id
            """)
    Optional<Quotation> findDetailedById(@Param("id") Long id);

    @Query(value = """
            select q from Quotation q join fetch q.party p left join fetch q.authorizedBy
            where (:search is null or lower(q.quotationNo) like lower(concat('%', :search, '%'))
                or lower(p.name) like lower(concat('%', :search, '%')))
            and (:partyId is null or p.id = :partyId)
            and (:status is null or q.status = :status)
            and (:from is null or q.quotationDate >= :from)
            and (:to is null or q.quotationDate <= :to)
            order by q.id desc
            """,
            countQuery = """
            select count(q) from Quotation q join q.party p
            where (:search is null or lower(q.quotationNo) like lower(concat('%', :search, '%'))
                or lower(p.name) like lower(concat('%', :search, '%')))
            and (:partyId is null or p.id = :partyId)
            and (:status is null or q.status = :status)
            and (:from is null or q.quotationDate >= :from)
            and (:to is null or q.quotationDate <= :to)
            """)
    Page<Quotation> search(@Param("search") String search, @Param("partyId") Long partyId,
                           @Param("status") String status, @Param("from") LocalDate from,
                           @Param("to") LocalDate to, Pageable pageable);
}
