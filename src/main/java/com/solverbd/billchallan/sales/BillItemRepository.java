package com.solverbd.billchallan.sales;

import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;

import java.time.LocalDate;
import java.util.List;

public interface BillItemRepository extends JpaRepository<BillItem, Long> {

    List<BillItem> findByBillIdOrderBySortOrderAsc(Long billId);

    @Query("""
            select i from BillItem i join fetch i.bill b join fetch b.party p left join fetch i.product
            where b.isActive = true and b.billDate between :from and :to
            and (:partyId is null or p.id = :partyId)
            order by b.billDate asc, i.id asc
            """)
    List<BillItem> findForSalesReport(@Param("from") LocalDate from, @Param("to") LocalDate to,
                                      @Param("partyId") Long partyId);
}
