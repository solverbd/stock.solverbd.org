package com.solverbd.billchallan.sales;

import com.solverbd.billchallan.common.entity.BaseEntity;
import jakarta.persistence.Column;
import jakarta.persistence.Entity;
import jakarta.persistence.Table;
import com.solverbd.billchallan.party.Party;
import com.solverbd.billchallan.settings.SignatureAuthority;
import jakarta.persistence.FetchType;
import jakarta.persistence.JoinColumn;
import jakarta.persistence.ManyToOne;
import java.time.LocalDate;

@Entity
@Table(name = "work_orders")
public class WorkOrder extends BaseEntity {

    @Column(name = "work_order_no", nullable = false, length = 40)
    private String workOrderNo;

    @Column(name = "work_order_date", nullable = false)
    private LocalDate workOrderDate;

    @ManyToOne(fetch = FetchType.LAZY)
    @JoinColumn(name = "party_id", nullable = false)
    private Party party;

    @Column(name = "title", nullable = false, length = 200)
    private String title;

    @Column(name = "description", length = 1000)
    private String description;

    @Column(name = "file_path", length = 255)
    private String filePath;

    @Column(name = "file_name", length = 255)
    private String fileName;

    @Column(name = "status", nullable = false, length = 20)
    private String status;

    @Column(name = "expected_delivery_date")
    private LocalDate expectedDeliveryDate;

    @Column(name = "notes", length = 500)
    private String notes;

    @Column(name = "prepared_by_id")
    private Long preparedById;

    @ManyToOne(fetch = FetchType.LAZY)
    @JoinColumn(name = "authorized_by_id")
    private SignatureAuthority authorizedBy;


    public String getWorkOrderNo() { return workOrderNo; }
    public void setWorkOrderNo(String workOrderNo) { this.workOrderNo = workOrderNo; }

    public LocalDate getWorkOrderDate() { return workOrderDate; }
    public void setWorkOrderDate(LocalDate workOrderDate) { this.workOrderDate = workOrderDate; }

    public Party getParty() { return party; }
    public void setParty(Party party) { this.party = party; }

    public String getTitle() { return title; }
    public void setTitle(String title) { this.title = title; }

    public String getDescription() { return description; }
    public void setDescription(String description) { this.description = description; }

    public String getFilePath() { return filePath; }
    public void setFilePath(String filePath) { this.filePath = filePath; }

    public String getFileName() { return fileName; }
    public void setFileName(String fileName) { this.fileName = fileName; }

    public String getStatus() { return status; }
    public void setStatus(String status) { this.status = status; }

    public LocalDate getExpectedDeliveryDate() { return expectedDeliveryDate; }
    public void setExpectedDeliveryDate(LocalDate expectedDeliveryDate) { this.expectedDeliveryDate = expectedDeliveryDate; }

    public String getNotes() { return notes; }
    public void setNotes(String notes) { this.notes = notes; }

    public Long getPreparedById() { return preparedById; }
    public void setPreparedById(Long preparedById) { this.preparedById = preparedById; }

    public SignatureAuthority getAuthorizedBy() { return authorizedBy; }
    public void setAuthorizedBy(SignatureAuthority authorizedBy) { this.authorizedBy = authorizedBy; }

}
