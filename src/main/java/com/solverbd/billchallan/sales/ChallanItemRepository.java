package com.solverbd.billchallan.sales;

import org.springframework.data.jpa.repository.JpaRepository;

import java.util.List;

public interface ChallanItemRepository extends JpaRepository<ChallanItem, Long> {
    List<ChallanItem> findByChallanIdOrderBySortOrderAsc(Long challanId);
}
