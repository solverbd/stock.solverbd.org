package com.solverbd.billchallan.sales;

import com.solverbd.billchallan.common.entity.BaseEntity;
import jakarta.persistence.Column;
import jakarta.persistence.Entity;
import jakarta.persistence.Table;
import com.solverbd.billchallan.party.Party;
import com.solverbd.billchallan.quotation.Quotation;
import com.solverbd.billchallan.settings.SignatureAuthority;
import jakarta.persistence.CascadeType;
import jakarta.persistence.FetchType;
import jakarta.persistence.JoinColumn;
import jakarta.persistence.ManyToOne;
import jakarta.persistence.OneToMany;
import jakarta.persistence.OrderBy;
import java.math.BigDecimal;
import java.time.LocalDate;
import java.util.ArrayList;
import java.util.List;

@Entity
@Table(name = "bills")
public class Bill extends BaseEntity {

    @Column(name = "bill_no", nullable = false, length = 40)
    private String billNo;

    @Column(name = "bill_date", nullable = false)
    private LocalDate billDate;

    @ManyToOne(fetch = FetchType.LAZY)
    @JoinColumn(name = "party_id", nullable = false)
    private Party party;

    @ManyToOne(fetch = FetchType.LAZY)
    @JoinColumn(name = "work_order_id")
    private WorkOrder workOrder;

    @ManyToOne(fetch = FetchType.LAZY)
    @JoinColumn(name = "quotation_id")
    private Quotation quotation;

    @Column(name = "bill_type", nullable = false, length = 30)
    private String billType;

    @Column(name = "vat_type", nullable = false, length = 20)
    private String vatType;

    @Column(name = "vat_percent", nullable = false, precision = 6, scale = 2)
    private BigDecimal vatPercent;

    @Column(name = "ait_percent", nullable = false, precision = 6, scale = 2)
    private BigDecimal aitPercent;

    @Column(name = "subtotal", nullable = false, precision = 14, scale = 2)
    private BigDecimal subtotal;

    @Column(name = "discount", nullable = false, precision = 14, scale = 2)
    private BigDecimal discount;

    @Column(name = "vat_amount", nullable = false, precision = 14, scale = 2)
    private BigDecimal vatAmount;

    @Column(name = "ait_amount", nullable = false, precision = 14, scale = 2)
    private BigDecimal aitAmount;

    @Column(name = "total_amount", nullable = false, precision = 14, scale = 2)
    private BigDecimal totalAmount;

    @Column(name = "paid_amount", nullable = false, precision = 14, scale = 2)
    private BigDecimal paidAmount;

    @Column(name = "due_amount", nullable = false, precision = 14, scale = 2)
    private BigDecimal dueAmount;

    @Column(name = "status", nullable = false, length = 20)
    private String status;

    @Column(name = "locked", nullable = false)
    private boolean locked;

    @Column(name = "notes", length = 1000)
    private String notes;

    @Column(name = "prepared_by_id")
    private Long preparedById;

    @ManyToOne(fetch = FetchType.LAZY)
    @JoinColumn(name = "authorized_by_id")
    private SignatureAuthority authorizedBy;

    @OneToMany(mappedBy = "bill", cascade = CascadeType.ALL, orphanRemoval = true)
    @OrderBy("sortOrder ASC")
    private List<BillItem> items;

    @OneToMany(mappedBy = "bill")
    private List<Challan> challans;


    public void addItem(BillItem item) {
        if (this.items == null) this.items = new ArrayList<>();
        this.items.add(item);
    }

    public void addChallan(Challan item) {
        if (this.challans == null) this.challans = new ArrayList<>();
        this.challans.add(item);
    }

    public String getBillNo() { return billNo; }
    public void setBillNo(String billNo) { this.billNo = billNo; }

    public LocalDate getBillDate() { return billDate; }
    public void setBillDate(LocalDate billDate) { this.billDate = billDate; }

    public Party getParty() { return party; }
    public void setParty(Party party) { this.party = party; }

    public WorkOrder getWorkOrder() { return workOrder; }
    public void setWorkOrder(WorkOrder workOrder) { this.workOrder = workOrder; }

    public Quotation getQuotation() { return quotation; }
    public void setQuotation(Quotation quotation) { this.quotation = quotation; }

    public String getBillType() { return billType; }
    public void setBillType(String billType) { this.billType = billType; }

    public String getVatType() { return vatType; }
    public void setVatType(String vatType) { this.vatType = vatType; }

    public BigDecimal getVatPercent() { return vatPercent; }
    public void setVatPercent(BigDecimal vatPercent) { this.vatPercent = vatPercent; }

    public BigDecimal getAitPercent() { return aitPercent; }
    public void setAitPercent(BigDecimal aitPercent) { this.aitPercent = aitPercent; }

    public BigDecimal getSubtotal() { return subtotal; }
    public void setSubtotal(BigDecimal subtotal) { this.subtotal = subtotal; }

    public BigDecimal getDiscount() { return discount; }
    public void setDiscount(BigDecimal discount) { this.discount = discount; }

    public BigDecimal getVatAmount() { return vatAmount; }
    public void setVatAmount(BigDecimal vatAmount) { this.vatAmount = vatAmount; }

    public BigDecimal getAitAmount() { return aitAmount; }
    public void setAitAmount(BigDecimal aitAmount) { this.aitAmount = aitAmount; }

    public BigDecimal getTotalAmount() { return totalAmount; }
    public void setTotalAmount(BigDecimal totalAmount) { this.totalAmount = totalAmount; }

    public BigDecimal getPaidAmount() { return paidAmount; }
    public void setPaidAmount(BigDecimal paidAmount) { this.paidAmount = paidAmount; }

    public BigDecimal getDueAmount() { return dueAmount; }
    public void setDueAmount(BigDecimal dueAmount) { this.dueAmount = dueAmount; }

    public String getStatus() { return status; }
    public void setStatus(String status) { this.status = status; }

    public boolean isLocked() { return locked; }
    public void setLocked(boolean locked) { this.locked = locked; }

    public String getNotes() { return notes; }
    public void setNotes(String notes) { this.notes = notes; }

    public Long getPreparedById() { return preparedById; }
    public void setPreparedById(Long preparedById) { this.preparedById = preparedById; }

    public SignatureAuthority getAuthorizedBy() { return authorizedBy; }
    public void setAuthorizedBy(SignatureAuthority authorizedBy) { this.authorizedBy = authorizedBy; }

    public List<BillItem> getItems() { return items; }
    public void setItems(List<BillItem> items) { this.items = items; }

    public List<Challan> getChallans() { return challans; }
    public void setChallans(List<Challan> challans) { this.challans = challans; }

}
