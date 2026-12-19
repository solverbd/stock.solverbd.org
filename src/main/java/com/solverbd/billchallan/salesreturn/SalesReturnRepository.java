package com.solverbd.billchallan.salesreturn;

import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;

import java.time.LocalDate;
import java.util.List;
import java.util.Optional;

public interface SalesReturnRepository extends JpaRepository<SalesReturn, Long> {

    @Query("select r from SalesReturn r join fetch r.party left join fetch r.bill where r.id = :id")
    Optional<SalesReturn> findDetailedById(@Param("id") Long id);

    @Query(value = """
            select r from SalesReturn r join fetch r.party p left join fetch r.bill
            where (:search is null or lower(r.returnNo) like lower(concat('%', :search, '%'))
                or lower(p.name) like lower(concat('%', :search, '%')))
            and (:partyId is null or p.id = :partyId)
            and (:from is null or r.returnDate >= :from)
            and (:to is null or r.returnDate <= :to)
            order by r.id desc
            """,
            countQuery = """
            select count(r) from SalesReturn r join r.party p
            where (:search is null or lower(r.returnNo) like lower(concat('%', :search, '%'))
                or lower(p.name) like lower(concat('%', :search, '%')))
            and (:partyId is null or p.id = :partyId)
            and (:from is null or r.returnDate >= :from)
            and (:to is null or r.returnDate <= :to)
            """)
    Page<SalesReturn> search(@Param("search") String search, @Param("partyId") Long partyId,
                             @Param("from") LocalDate from, @Param("to") LocalDate to, Pageable pageable);

    @Query("select r from SalesReturn r join fetch r.party p where r.isActive = true and r.returnDate between :from and :to order by r.returnDate asc, r.id asc")
    List<SalesReturn> findAllBetween(@Param("from") LocalDate from, @Param("to") LocalDate to);
}
