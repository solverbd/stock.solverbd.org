package com.solverbd.billchallan.common;

import com.solverbd.billchallan.common.exception.BusinessException;
import com.solverbd.billchallan.common.util.Money;
import com.solverbd.billchallan.common.util.TotalsCalculator;
import org.junit.jupiter.api.Test;

import java.math.BigDecimal;
import java.util.List;

import static org.assertj.core.api.Assertions.assertThat;
import static org.assertj.core.api.Assertions.assertThatThrownBy;

class TotalsCalculatorTest {

    private List<TotalsCalculator.LineInput> lines() {
        return List.of(
                new TotalsCalculator.LineInput(new BigDecimal("10"), new BigDecimal("65"), new BigDecimal("50")),
                new TotalsCalculator.LineInput(new BigDecimal("1"), new BigDecimal("1500"), BigDecimal.ZERO));
    }

    @Test
    void calculatesSubtotalDiscountAndNoVat() {
        TotalsCalculator.Totals t = TotalsCalculator.calculate(lines(), "NONE", BigDecimal.ZERO, BigDecimal.ZERO);
        assertThat(t.subtotal()).isEqualByComparingTo("2150");
        assertThat(t.discount()).isEqualByComparingTo("50");
        assertThat(t.netBase()).isEqualByComparingTo("2100");
        assertThat(t.vatAmount()).isEqualByComparingTo("0");
        assertThat(t.totalAmount()).isEqualByComparingTo("2100");
        assertThat(t.lines().get(0).lineTotal()).isEqualByComparingTo("600");
    }

    @Test
    void vatOnTotalIsComputedOnNetBase() {
        TotalsCalculator.Totals t = TotalsCalculator.calculate(lines(), "VAT_ON_TOTAL", new BigDecimal("5"), BigDecimal.ZERO);
        assertThat(t.vatAmount()).isEqualByComparingTo("105");
        assertThat(t.totalAmount()).isEqualByComparingTo("2205");
    }

    @Test
    void aitIsDeductedFromPayable() {
        TotalsCalculator.Totals t = TotalsCalculator.calculate(lines(), "AIT", BigDecimal.ZERO, new BigDecimal("2"));
        assertThat(t.aitAmount()).isEqualByComparingTo("42");
        assertThat(t.totalAmount()).isEqualByComparingTo("2058");
    }

    @Test
    void vatAndAitCombined() {
        TotalsCalculator.Totals t = TotalsCalculator.calculate(lines(), "VAT_AIT", new BigDecimal("5"), new BigDecimal("1"));
        assertThat(t.vatAmount()).isEqualByComparingTo("105");
        assertThat(t.aitAmount()).isEqualByComparingTo("21");
        assertThat(t.totalAmount()).isEqualByComparingTo("2184");
    }

    @Test
    void vatOnProductDoesNotAddTax() {
        TotalsCalculator.Totals t = TotalsCalculator.calculate(lines(), "VAT_ON_PRODUCT", new BigDecimal("15"), BigDecimal.ZERO);
        assertThat(t.vatAmount()).isEqualByComparingTo("0");
        assertThat(t.totalAmount()).isEqualByComparingTo("2100");
    }

    @Test
    void rejectsEmptyLines() {
        assertThatThrownBy(() -> TotalsCalculator.calculate(List.of(), "NONE", BigDecimal.ZERO, BigDecimal.ZERO))
                .isInstanceOf(BusinessException.class);
    }

    @Test
    void rejectsDiscountLargerThanLineAmount() {
        var bad = List.of(new TotalsCalculator.LineInput(new BigDecimal("1"), new BigDecimal("10"), new BigDecimal("11")));
        assertThatThrownBy(() -> TotalsCalculator.calculate(bad, "NONE", BigDecimal.ZERO, BigDecimal.ZERO))
                .isInstanceOf(BusinessException.class);
    }

    @Test
    void rejectsZeroQuantity() {
        var bad = List.of(new TotalsCalculator.LineInput(BigDecimal.ZERO, new BigDecimal("10"), BigDecimal.ZERO));
        assertThatThrownBy(() -> TotalsCalculator.calculate(bad, "NONE", BigDecimal.ZERO, BigDecimal.ZERO))
                .isInstanceOf(BusinessException.class);
    }

    @Test
    void moneyHelpersScaleAndNullZero() {
        assertThat(Money.nz(null)).isEqualByComparingTo("0");
        assertThat(Money.scale(new BigDecimal("10.1"))).isEqualByComparingTo("10.10");
        assertThat(Money.percentOf(new BigDecimal("2100"), new BigDecimal("5"))).isEqualByComparingTo("105.00");
    }
}
