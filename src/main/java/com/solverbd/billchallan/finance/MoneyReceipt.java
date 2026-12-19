package com.solverbd.billchallan.finance;

import com.solverbd.billchallan.common.entity.BaseEntity;
import jakarta.persistence.Column;
import jakarta.persistence.Entity;
import jakarta.persistence.Table;
import com.solverbd.billchallan.party.Party;
import com.solverbd.billchallan.settings.SignatureAuthority;
import jakarta.persistence.CascadeType;
import jakarta.persistence.FetchType;
import jakarta.persistence.JoinColumn;
import jakarta.persistence.ManyToOne;
import jakarta.persistence.OneToMany;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.util.ArrayList;
import java.util.List;

@Entity
@Table(name = "money_receipts")
public class MoneyReceipt extends BaseEntity {

    @Column(name = "receipt_no", nullable = false, length = 40)
    private String receiptNo;

    @Column(name = "receipt_date", nullable = false)
    private LocalDate receiptDate;

    @ManyToOne(fetch = FetchType.LAZY)
    @JoinColumn(name = "party_id", nullable = false)
    private Party party;

    @Column(name = "amount", nullable = false, precision = 14, scale = 2)
    private BigDecimal amount;

    @Column(name = "payment_method", nullable = false, length = 30)
    private String paymentMethod;

    @Column(name = "reference_no", length = 80)
    private String referenceNo;

    @Column(name = "notes", length = 500)
    private String notes;

    @Column(name = "locked", nullable = false)
    private boolean locked;

    @Column(name = "prepared_by_id")
    private Long preparedById;

    @ManyToOne(fetch = FetchType.LAZY)
    @JoinColumn(name = "authorized_by_id")
    private SignatureAuthority authorizedBy;

    @OneToMany(mappedBy = "receipt", cascade = CascadeType.ALL, orphanRemoval = true)
    private List<MoneyReceiptAllocation> allocations;


    public void addAllocation(MoneyReceiptAllocation item) {
        if (this.allocations == null) this.allocations = new ArrayList<>();
        this.allocations.add(item);
    }

    public String getReceiptNo() { return receiptNo; }
    public void setReceiptNo(String receiptNo) { this.receiptNo = receiptNo; }

    public LocalDate getReceiptDate() { return receiptDate; }
    public void setReceiptDate(LocalDate receiptDate) { this.receiptDate = receiptDate; }

    public Party getParty() { return party; }
    public void setParty(Party party) { this.party = party; }

    public BigDecimal getAmount() { return amount; }
    public void setAmount(BigDecimal amount) { this.amount = amount; }

    public String getPaymentMethod() { return paymentMethod; }
    public void setPaymentMethod(String paymentMethod) { this.paymentMethod = paymentMethod; }

    public String getReferenceNo() { return referenceNo; }
    public void setReferenceNo(String referenceNo) { this.referenceNo = referenceNo; }

    public String getNotes() { return notes; }
    public void setNotes(String notes) { this.notes = notes; }

    public boolean isLocked() { return locked; }
    public void setLocked(boolean locked) { this.locked = locked; }

    public Long getPreparedById() { return preparedById; }
    public void setPreparedById(Long preparedById) { this.preparedById = preparedById; }

    public SignatureAuthority getAuthorizedBy() { return authorizedBy; }
    public void setAuthorizedBy(SignatureAuthority authorizedBy) { this.authorizedBy = authorizedBy; }

    public List<MoneyReceiptAllocation> getAllocations() { return allocations; }
    public void setAllocations(List<MoneyReceiptAllocation> allocations) { this.allocations = allocations; }

}
