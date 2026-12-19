package com.solverbd.billchallan.sales;

import com.solverbd.billchallan.common.entity.BaseEntity;
import jakarta.persistence.Column;
import jakarta.persistence.Entity;
import jakarta.persistence.Table;
import com.solverbd.billchallan.party.Party;
import jakarta.persistence.CascadeType;
import jakarta.persistence.FetchType;
import jakarta.persistence.JoinColumn;
import jakarta.persistence.ManyToOne;
import jakarta.persistence.OneToMany;
import java.time.LocalDate;
import java.util.ArrayList;
import java.util.List;

@Entity
@Table(name = "challans")
public class Challan extends BaseEntity {

    @Column(name = "challan_no", nullable = false, length = 40)
    private String challanNo;

    @Column(name = "challan_date", nullable = false)
    private LocalDate challanDate;

    @ManyToOne(fetch = FetchType.LAZY)
    @JoinColumn(name = "bill_id")
    private Bill bill;

    @ManyToOne(fetch = FetchType.LAZY)
    @JoinColumn(name = "party_id", nullable = false)
    private Party party;

    @Column(name = "status", nullable = false, length = 20)
    private String status;

    @Column(name = "delivery_note", length = 500)
    private String deliveryNote;

    @Column(name = "received_by", length = 120)
    private String receivedBy;

    @OneToMany(mappedBy = "challan", cascade = CascadeType.ALL, orphanRemoval = true)
    private List<ChallanItem> items;


    public void addItem(ChallanItem item) {
        if (this.items == null) this.items = new ArrayList<>();
        this.items.add(item);
    }

    public String getChallanNo() { return challanNo; }
    public void setChallanNo(String challanNo) { this.challanNo = challanNo; }

    public LocalDate getChallanDate() { return challanDate; }
    public void setChallanDate(LocalDate challanDate) { this.challanDate = challanDate; }

    public Bill getBill() { return bill; }
    public void setBill(Bill bill) { this.bill = bill; }

    public Party getParty() { return party; }
    public void setParty(Party party) { this.party = party; }

    public String getStatus() { return status; }
    public void setStatus(String status) { this.status = status; }

    public String getDeliveryNote() { return deliveryNote; }
    public void setDeliveryNote(String deliveryNote) { this.deliveryNote = deliveryNote; }

    public String getReceivedBy() { return receivedBy; }
    public void setReceivedBy(String receivedBy) { this.receivedBy = receivedBy; }

    public List<ChallanItem> getItems() { return items; }
    public void setItems(List<ChallanItem> items) { this.items = items; }

}
