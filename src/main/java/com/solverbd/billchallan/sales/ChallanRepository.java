package com.solverbd.billchallan.sales;

import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;

import java.time.LocalDate;
import java.util.List;
import java.util.Optional;

public interface ChallanRepository extends JpaRepository<Challan, Long> {

    @Query("""
            select c from Challan c join fetch c.party p left join fetch c.bill left join fetch c.bill.workOrder
            where c.id = :id
            """)
    Optional<Challan> findDetailedById(@Param("id") Long id);

    @Query(value = """
            select c from Challan c join fetch c.party p left join fetch c.bill
            where (:search is null or lower(c.challanNo) like lower(concat('%', :search, '%'))
                or lower(coalesce(c.bill.billNo,'')) like lower(concat('%', :search, '%'))
                or lower(p.name) like lower(concat('%', :search, '%')))
            and (:partyId is null or p.id = :partyId)
            and (:from is null or c.challanDate >= :from)
            and (:to is null or c.challanDate <= :to)
            order by c.id desc
            """,
            countQuery = """
            select count(c) from Challan c join c.party p left join c.bill b
            where (:search is null or lower(c.challanNo) like lower(concat('%', :search, '%'))
                or lower(coalesce(b.billNo,'')) like lower(concat('%', :search, '%'))
                or lower(p.name) like lower(concat('%', :search, '%')))
            and (:partyId is null or p.id = :partyId)
            and (:from is null or c.challanDate >= :from)
            and (:to is null or c.challanDate <= :to)
            """)
    Page<Challan> search(@Param("search") String search, @Param("partyId") Long partyId,
                         @Param("from") LocalDate from, @Param("to") LocalDate to, Pageable pageable);

    @Query("select c from Challan c join fetch c.party left join fetch c.bill where c.bill.id = :billId order by c.id asc")
    List<Challan> findByBillId(@Param("billId") Long billId);

    @Query("select c from Challan c join fetch c.party p left join fetch c.bill where c.isActive = true and c.challanDate between :from and :to order by c.challanDate asc, c.id asc")
    List<Challan> findAllBetween(@Param("from") LocalDate from, @Param("to") LocalDate to);
}
