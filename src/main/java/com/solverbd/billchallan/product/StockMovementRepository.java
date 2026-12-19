package com.solverbd.billchallan.product;

import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;

import java.time.LocalDate;

public interface StockMovementRepository extends JpaRepository<StockMovement, Long> {

    @Query("""
            select m from StockMovement m join fetch m.product p
            where (:productId is null or p.id = :productId)
            and (:from is null or m.movementDate >= :from)
            and (:to is null or m.movementDate <= :to)
            order by m.id desc
            """)
    Page<StockMovement> search(@Param("productId") Long productId, @Param("from") LocalDate from,
                               @Param("to") LocalDate to, Pageable pageable);
}
