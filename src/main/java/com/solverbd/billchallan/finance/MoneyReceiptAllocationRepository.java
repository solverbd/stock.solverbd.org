package com.solverbd.billchallan.finance;

import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;

import java.util.List;

public interface MoneyReceiptAllocationRepository extends JpaRepository<MoneyReceiptAllocation, Long> {

    List<MoneyReceiptAllocation> findByReceiptId(Long receiptId);

    @Query("select a from MoneyReceiptAllocation a join fetch a.bill b where a.receipt.id = :receiptId order by b.billDate asc")
    List<MoneyReceiptAllocation> findByReceiptIdWithBill(@Param("receiptId") Long receiptId);

    @Query("select a from MoneyReceiptAllocation a join fetch a.bill where a.bill.id = :billId")
    List<MoneyReceiptAllocation> findByBillId(@Param("billId") Long billId);
}
