package com.solverbd.billchallan.common.util;

import com.solverbd.billchallan.common.exception.BusinessException;

import java.math.BigDecimal;
import java.util.List;

/**
 * Single source of truth for document math (quotations, bills, sales returns).
 * VAT types: NONE, VAT_ON_TOTAL (VAT added on subtotal after discount), AIT (deducted at source from payable),
 * VAT_AIT (both), VAT_ON_PRODUCT (VAT embedded in product price, not added).
 */
public final class TotalsCalculator {

    private TotalsCalculator() {
    }

    public record LineInput(BigDecimal quantity, BigDecimal unitPrice, BigDecimal discount) {
    }

    public record LineResult(BigDecimal quantity, BigDecimal unitPrice, BigDecimal discount, BigDecimal lineTotal) {
    }

    public record Totals(BigDecimal subtotal, BigDecimal discount, BigDecimal netBase,
                         BigDecimal vatAmount, BigDecimal aitAmount, BigDecimal totalAmount, List<LineResult> lines) {
    }

    public static Totals calculate(List<LineInput> inputs, String vatType, BigDecimal vatPercent, BigDecimal aitPercent) {
        if (inputs == null || inputs.isEmpty()) {
            throw new BusinessException("VALIDATION_FAILED", "At least one line item is required.");
        }
        BigDecimal subtotal = BigDecimal.ZERO;
        BigDecimal totalDiscount = BigDecimal.ZERO;
        List<LineResult> results = new java.util.ArrayList<>();
        for (LineInput in : inputs) {
            if (in.quantity() == null || in.quantity().signum() <= 0) {
                throw new BusinessException("VALIDATION_FAILED", "Quantity must be greater than zero on every line.");
            }
            if (in.unitPrice() == null || in.unitPrice().signum() < 0) {
                throw new BusinessException("VALIDATION_FAILED", "Unit price cannot be negative.");
            }
            BigDecimal lineDiscount = Money.nz(in.discount());
            if (lineDiscount.signum() < 0) {
                throw new BusinessException("VALIDATION_FAILED", "Discount cannot be negative.");
            }
            BigDecimal gross = in.quantity().multiply(in.unitPrice());
            if (lineDiscount.compareTo(gross) > 0) {
                throw new BusinessException("VALIDATION_FAILED", "Discount cannot exceed the line amount.");
            }
            BigDecimal lineTotal = Money.scale(gross.subtract(lineDiscount));
            subtotal = subtotal.add(gross);
            totalDiscount = totalDiscount.add(lineDiscount);
            results.add(new LineResult(in.quantity(), Money.scale(in.unitPrice()), Money.scale(lineDiscount), lineTotal));
        }
        subtotal = Money.scale(subtotal);
        totalDiscount = Money.scale(totalDiscount);
        BigDecimal netBase = Money.scale(subtotal.subtract(totalDiscount));

        String type = vatType == null ? "NONE" : vatType.toUpperCase();
        BigDecimal vatAmount = BigDecimal.ZERO.setScale(2);
        BigDecimal aitAmount = BigDecimal.ZERO.setScale(2);
        switch (type) {
            case "NONE", "VAT_ON_PRODUCT" -> {
                // no additional tax charged
            }
            case "VAT_ON_TOTAL" -> vatAmount = Money.percentOf(netBase, vatPercent);
            case "AIT" -> aitAmount = Money.percentOf(netBase, aitPercent);
            case "VAT_AIT" -> {
                vatAmount = Money.percentOf(netBase, vatPercent);
                aitAmount = Money.percentOf(netBase, aitPercent);
            }
            default -> throw new BusinessException("VALIDATION_FAILED",
                    "VAT type must be one of NONE, VAT_ON_TOTAL, AIT, VAT_AIT or VAT_ON_PRODUCT.");
        }
        BigDecimal total = Money.scale(netBase.add(vatAmount).subtract(aitAmount));
        return new Totals(subtotal, totalDiscount, netBase, vatAmount, aitAmount, total, results);
    }
}
