#!/usr/bin/env python3
"""Generates plain JPA entities (getters/setters) for Solver Bill Challan."""
import os
BASE = os.path.join(os.path.dirname(__file__), '..', 'src', 'main', 'java', 'com', 'solverbd', 'billchallan')

def cap(s): return s[0].upper() + s[1:]

def gen_entity(pkg, name, table, fields, imports=None, extra_class_annotations=None, relations=None):
    imports = imports or []
    lines = [f'package com.solverbd.billchallan.{pkg};', '']
    lines.append('import com.solverbd.billchallan.common.entity.BaseEntity;')
    lines.append('import jakarta.persistence.Column;')
    lines.append('import jakarta.persistence.Entity;')
    lines.append('import jakarta.persistence.Table;')
    seen=set()
    for i in sorted(set([x for x in imports if x != 'jakarta.persistence.Column'])):
        if i in seen: continue
        seen.add(i)
        lines.append(f'import {i};')
    lines.append('')
    if extra_class_annotations:
        for a in extra_class_annotations:
            lines.append(a)
    lines.append(f'@Entity')
    lines.append(f'@Table(name = "{table}")')
    lines.append(f'public class {name} extends BaseEntity {{')
    lines.append('')
    for f in fields:
        # f: (java_type_simple, name, column_annotations list)
        ftype, fname, anns = f
        for a in anns:
            lines.append(f'    {a}')
        lines.append(f'    private {ftype} {fname};')
        lines.append('')
    lines.append('')
    for f in fields:
        ftype, fname, anns = f
        if ftype.startswith('List<'):
            itemtype = ftype[5:-1]
            singular = fname[:-1] if fname.endswith('s') else fname
            c = cap(singular)
            lines.append(f'    public void add{c}({itemtype} item) {{')
            lines.append(f'        if (this.{fname} == null) this.{fname} = new ArrayList<>();')
            lines.append(f'        this.{fname}.add(item);')
            lines.append('    }')
            lines.append('')
    for f in fields:
        ftype, fname, _ = f
        c = cap(fname)
        lines.append(f'    public {ftype} get{c}() {{ return {fname}; }}')
        lines.append(f'    public void set{c}({ftype} {fname}) {{ this.{fname} = {fname}; }}')
        lines.append('')
    lines.append('}')
    outdir = os.path.join(BASE, pkg)
    os.makedirs(outdir, exist_ok=True)
    with open(os.path.join(outdir, f'{name}.java'), 'w') as fh:
        fh.write('\n'.join(lines) + '\n')

def col(name, nullable=True, length=None, precision=None, unique=False, column_def=None, name_=None):
    args = [f'name = "{name_ or name}"']
    if not nullable: args.append('nullable = false')
    if unique: args.append('unique = true')
    if length: args.append(f'length = {length}')
    if precision: args.append(f'precision = {precision[0]}, scale = {precision[1]}')
    if column_def: args.append(f'columnDefinition = "{column_def}"')
    return '@Column(' + ', '.join(args) + ')'

# ---------------- identity ----------------
gen_entity('identity', 'Role', 'roles', [
    ('String', 'name', [col('name', False, 80)]),
    ('String', 'code', [col('code', False, 40)]),
    ('String', 'description', [col('description', True, 255)]),
    ('Set<Permission>', 'permissions', [
        '@ManyToMany(fetch = FetchType.LAZY)',
        '@JoinTable(name = "role_permissions", joinColumns = @JoinColumn(name = "role_id"), inverseJoinColumns = @JoinColumn(name = "permission_id"))'
    ]),
], imports=['jakarta.persistence.FetchType', 'jakarta.persistence.JoinColumn', 'jakarta.persistence.JoinTable',
            'jakarta.persistence.ManyToMany', 'java.util.HashSet', 'java.util.Set'])

gen_entity('identity', 'Permission', 'permissions', [
    ('String', 'code', [col('code', False, 80)]),
    ('String', 'name', [col('name', False, 120)]),
    ('String', 'menuGroup', [col('menu_group', True, 60)]),
    ('String', 'description', [col('description', True, 255)]),
])

# User needs table name users
gen_entity('identity', 'User', 'users', [
    ('String', 'username', [col('username', False, 60)]),
    ('String', 'email', [col('email', False, 120)]),
    ('String', 'passwordHash', [col('password_hash', False, 100)]),
    ('String', 'fullName', [col('full_name', False, 120)]),
    ('String', 'userCode', [col('user_code', False, 40)]),
    ('String', 'phone', [col('phone', True, 30)]),
    ('Role', 'role', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "role_id", nullable = false)']),
    ('boolean', 'mustChangePassword', [col('must_change_password', False)]),
    ('LocalDateTime', 'lastLoginAt', [col('last_login_at')]),
], imports=['jakarta.persistence.FetchType', 'jakarta.persistence.JoinColumn', 'jakarta.persistence.ManyToOne',
            'java.time.LocalDateTime'])

# ---------------- settings ----------------
gen_entity('settings', 'AppSetting', 'app_settings', [
    ('String', 'companyName', [col('company_name', False, 150)]),
    ('String', 'companyAddress', [col('company_address', True, 255)]),
    ('String', 'companyPhone', [col('company_phone', True, 60)]),
    ('String', 'companyEmail', [col('company_email', True, 120)]),
    ('String', 'logoPath', [col('logo_path', True, 255)]),
    ('String', 'currency', [col('currency', False, 10)]),
    ('BigDecimal', 'defaultVatPercent', [col('default_vat_percent', False, precision=(6, 2))]),
    ('BigDecimal', 'defaultAitPercent', [col('default_ait_percent', False, precision=(6, 2))]),
    ('String', 'bankDetails', [col('bank_details', True, 500)]),
    ('String', 'termsAndConditions', [col('terms_and_conditions', True, 1000)]),
    ('String', 'invoiceFooter', [col('invoice_footer', True, 255)]),
], imports=['jakarta.persistence.Column', 'java.math.BigDecimal'])

gen_entity('settings', 'SignatureAuthority', 'signature_authorities', [
    ('String', 'name', [col('name', False, 120)]),
    ('String', 'designation', [col('designation', True, 120)]),
    ('String', 'authorityType', [col('authority_type', False, 30)]),
    ('String', 'phone', [col('phone', True, 30)]),
    ('String', 'email', [col('email', True, 120)]),
    ('String', 'signaturePath', [col('signature_path', True, 255)]),
    ('int', 'displayOrder', [col('display_order', False)]),
], imports=['jakarta.persistence.Column'])

# ---------------- party / supplier / product ----------------
gen_entity('party', 'Party', 'parties', [
    ('String', 'code', [col('code', False, 40)]),
    ('String', 'name', [col('name', False, 150)]),
    ('String', 'partyType', [col('party_type', False, 20)]),
    ('String', 'contactPerson', [col('contact_person', True, 120)]),
    ('String', 'phone', [col('phone', True, 30)]),
    ('String', 'email', [col('email', True, 120)]),
    ('String', 'address', [col('address', True, 255)]),
    ('String', 'district', [col('district', True, 80)]),
    ('String', 'groupName', [col('group_name', True, 80)]),
    ('BigDecimal', 'openingBalance', [col('opening_balance', False, precision=(14, 2))]),
], imports=['jakarta.persistence.Column', 'java.math.BigDecimal'])

gen_entity('supplier', 'Supplier', 'suppliers', [
    ('String', 'code', [col('code', False, 40)]),
    ('String', 'name', [col('name', False, 150)]),
    ('String', 'contactPerson', [col('contact_person', True, 120)]),
    ('String', 'phone', [col('phone', True, 30)]),
    ('String', 'email', [col('email', True, 120)]),
    ('String', 'address', [col('address', True, 255)]),
    ('String', 'category', [col('category', True, 80)]),
    ('BigDecimal', 'openingBalance', [col('opening_balance', False, precision=(14, 2))]),
], imports=['jakarta.persistence.Column', 'java.math.BigDecimal'])

gen_entity('product', 'Product', 'products', [
    ('String', 'code', [col('code', False, 40)]),
    ('String', 'name', [col('name', False, 160)]),
    ('String', 'category', [col('category', True, 80)]),
    ('String', 'brand', [col('brand', True, 80)]),
    ('String', 'unit', [col('unit', False, 30)]),
    ('String', 'description', [col('description', True, 255)]),
    ('BigDecimal', 'purchasePrice', [col('purchase_price', False, precision=(14, 2))]),
    ('BigDecimal', 'salePrice', [col('sale_price', False, precision=(14, 2))]),
    ('BigDecimal', 'stockQty', [col('stock_qty', False, precision=(14, 2))]),
    ('BigDecimal', 'reorderLevel', [col('reorder_level', False, precision=(14, 2))]),
], imports=['jakarta.persistence.Column', 'java.math.BigDecimal'])

gen_entity('product', 'StockMovement', 'stock_movements', [
    ('Product', 'product', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "product_id", nullable = false)']),
    ('String', 'movementType', [col('movement_type', False, 30)]),
    ('BigDecimal', 'quantity', [col('quantity', False, precision=(14, 2))]),
    ('BigDecimal', 'unitCost', [col('unit_cost', False, precision=(14, 2))]),
    ('String', 'referenceType', [col('reference_type', True, 30)]),
    ('String', 'referenceNo', [col('reference_no', True, 60)]),
    ('LocalDate', 'movementDate', [col('movement_date', False)]),
    ('String', 'note', [col('note', True, 255)]),
], imports=['jakarta.persistence.Column', 'jakarta.persistence.FetchType', 'jakarta.persistence.JoinColumn',
            'jakarta.persistence.ManyToOne', 'java.math.BigDecimal', 'java.time.LocalDate'])

# ---------------- quotation ----------------
gen_entity('quotation', 'Quotation', 'quotations', [
    ('String', 'quotationNo', [col('quotation_no', False, 40)]),
    ('LocalDate', 'quotationDate', [col('quotation_date', False)]),
    ('Party', 'party', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "party_id", nullable = false)']),
    ('LocalDate', 'validUntil', [col('valid_until')]),
    ('String', 'status', [col('status', False, 20)]),
    ('String', 'subject', [col('subject', True, 200)]),
    ('String', 'vatType', [col('vat_type', False, 20)]),
    ('BigDecimal', 'vatPercent', [col('vat_percent', False, precision=(6, 2))]),
    ('BigDecimal', 'subtotal', [col('subtotal', False, precision=(14, 2))]),
    ('BigDecimal', 'discount', [col('discount', False, precision=(14, 2))]),
    ('BigDecimal', 'vatAmount', [col('vat_amount', False, precision=(14, 2))]),
    ('BigDecimal', 'totalAmount', [col('total_amount', False, precision=(14, 2))]),
    ('String', 'notes', [col('notes', True, 1000)]),
    ('Long', 'preparedById', [col('prepared_by_id')]),
    ('SignatureAuthority', 'authorizedBy', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "authorized_by_id")']),
    ('List<QuotationItem>', 'items', ['@OneToMany(mappedBy = "quotation", cascade = CascadeType.ALL, orphanRemoval = true)', '@OrderBy("sortOrder ASC")']),
], imports=['jakarta.persistence.CascadeType', 'jakarta.persistence.Column', 'jakarta.persistence.FetchType',
            'jakarta.persistence.JoinColumn', 'jakarta.persistence.ManyToOne', 'jakarta.persistence.OneToMany',
            'jakarta.persistence.OrderBy', 'com.solverbd.billchallan.party.Party',
            'com.solverbd.billchallan.settings.SignatureAuthority', 'java.math.BigDecimal', 'java.time.LocalDate',
            'java.util.ArrayList', 'java.util.List'])

gen_entity('quotation', 'QuotationItem', 'quotation_items', [
    ('Quotation', 'quotation', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "quotation_id", nullable = false)']),
    ('Product', 'product', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "product_id")']),
    ('String', 'description', [col('description', False, 255)]),
    ('String', 'unit', [col('unit', True, 30)]),
    ('BigDecimal', 'quantity', [col('quantity', False, precision=(14, 2))]),
    ('BigDecimal', 'unitPrice', [col('unit_price', False, precision=(14, 2))]),
    ('BigDecimal', 'discount', [col('discount', False, precision=(14, 2))]),
    ('BigDecimal', 'lineTotal', [col('line_total', False, precision=(14, 2))]),
    ('int', 'sortOrder', [col('sort_order', False)]),
], imports=['jakarta.persistence.Column', 'jakarta.persistence.FetchType', 'jakarta.persistence.JoinColumn',
            'jakarta.persistence.ManyToOne', 'com.solverbd.billchallan.product.Product', 'java.math.BigDecimal'])

# ---------------- sales: work order, bill, challan ----------------
gen_entity('sales', 'WorkOrder', 'work_orders', [
    ('String', 'workOrderNo', [col('work_order_no', False, 40)]),
    ('LocalDate', 'workOrderDate', [col('work_order_date', False)]),
    ('Party', 'party', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "party_id", nullable = false)']),
    ('String', 'title', [col('title', False, 200)]),
    ('String', 'description', [col('description', True, 1000)]),
    ('String', 'filePath', [col('file_path', True, 255)]),
    ('String', 'fileName', [col('file_name', True, 255)]),
    ('String', 'status', [col('status', False, 20)]),
    ('LocalDate', 'expectedDeliveryDate', [col('expected_delivery_date')]),
    ('String', 'notes', [col('notes', True, 500)]),
    ('Long', 'preparedById', [col('prepared_by_id')]),
    ('SignatureAuthority', 'authorizedBy', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "authorized_by_id")']),
], imports=['jakarta.persistence.Column', 'jakarta.persistence.FetchType', 'jakarta.persistence.JoinColumn',
            'jakarta.persistence.ManyToOne', 'com.solverbd.billchallan.party.Party',
            'com.solverbd.billchallan.settings.SignatureAuthority', 'java.time.LocalDate'])

gen_entity('sales', 'Bill', 'bills', [
    ('String', 'billNo', [col('bill_no', False, 40)]),
    ('LocalDate', 'billDate', [col('bill_date', False)]),
    ('Party', 'party', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "party_id", nullable = false)']),
    ('WorkOrder', 'workOrder', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "work_order_id")']),
    ('Quotation', 'quotation', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "quotation_id")']),
    ('String', 'billType', [col('bill_type', False, 30)]),
    ('String', 'vatType', [col('vat_type', False, 20)]),
    ('BigDecimal', 'vatPercent', [col('vat_percent', False, precision=(6, 2))]),
    ('BigDecimal', 'aitPercent', [col('ait_percent', False, precision=(6, 2))]),
    ('BigDecimal', 'subtotal', [col('subtotal', False, precision=(14, 2))]),
    ('BigDecimal', 'discount', [col('discount', False, precision=(14, 2))]),
    ('BigDecimal', 'vatAmount', [col('vat_amount', False, precision=(14, 2))]),
    ('BigDecimal', 'aitAmount', [col('ait_amount', False, precision=(14, 2))]),
    ('BigDecimal', 'totalAmount', [col('total_amount', False, precision=(14, 2))]),
    ('BigDecimal', 'paidAmount', [col('paid_amount', False, precision=(14, 2))]),
    ('BigDecimal', 'dueAmount', [col('due_amount', False, precision=(14, 2))]),
    ('String', 'status', [col('status', False, 20)]),
    ('boolean', 'locked', [col('locked', False)]),
    ('String', 'notes', [col('notes', True, 1000)]),
    ('Long', 'preparedById', [col('prepared_by_id')]),
    ('SignatureAuthority', 'authorizedBy', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "authorized_by_id")']),
    ('List<BillItem>', 'items', ['@OneToMany(mappedBy = "bill", cascade = CascadeType.ALL, orphanRemoval = true)', '@OrderBy("sortOrder ASC")']),
    ('List<Challan>', 'challans', ['@OneToMany(mappedBy = "bill")']),
], imports=['jakarta.persistence.CascadeType', 'jakarta.persistence.Column', 'jakarta.persistence.FetchType',
            'jakarta.persistence.JoinColumn', 'jakarta.persistence.ManyToOne', 'jakarta.persistence.OneToMany',
            'jakarta.persistence.OrderBy', 'com.solverbd.billchallan.party.Party',
            'com.solverbd.billchallan.quotation.Quotation',
            'com.solverbd.billchallan.settings.SignatureAuthority', 'java.math.BigDecimal', 'java.time.LocalDate',
            'java.util.ArrayList', 'java.util.List'])

gen_entity('sales', 'BillItem', 'bill_items', [
    ('Bill', 'bill', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "bill_id", nullable = false)']),
    ('Product', 'product', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "product_id")']),
    ('String', 'description', [col('description', False, 255)]),
    ('String', 'unit', [col('unit', True, 30)]),
    ('BigDecimal', 'quantity', [col('quantity', False, precision=(14, 2))]),
    ('BigDecimal', 'unitPrice', [col('unit_price', False, precision=(14, 2))]),
    ('BigDecimal', 'discount', [col('discount', False, precision=(14, 2))]),
    ('BigDecimal', 'lineTotal', [col('line_total', False, precision=(14, 2))]),
    ('int', 'sortOrder', [col('sort_order', False)]),
], imports=['jakarta.persistence.Column', 'jakarta.persistence.FetchType', 'jakarta.persistence.JoinColumn',
            'jakarta.persistence.ManyToOne', 'com.solverbd.billchallan.product.Product', 'java.math.BigDecimal'])

gen_entity('sales', 'Challan', 'challans', [
    ('String', 'challanNo', [col('challan_no', False, 40)]),
    ('LocalDate', 'challanDate', [col('challan_date', False)]),
    ('Bill', 'bill', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "bill_id")']),
    ('Party', 'party', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "party_id", nullable = false)']),
    ('String', 'status', [col('status', False, 20)]),
    ('String', 'deliveryNote', [col('delivery_note', True, 500)]),
    ('String', 'receivedBy', [col('received_by', True, 120)]),
    ('List<ChallanItem>', 'items', ['@OneToMany(mappedBy = "challan", cascade = CascadeType.ALL, orphanRemoval = true)']),
], imports=['jakarta.persistence.CascadeType', 'jakarta.persistence.Column', 'jakarta.persistence.FetchType',
            'jakarta.persistence.JoinColumn', 'jakarta.persistence.ManyToOne', 'jakarta.persistence.OneToMany',
            'com.solverbd.billchallan.party.Party', 'java.time.LocalDate', 'java.util.ArrayList', 'java.util.List'])

gen_entity('sales', 'ChallanItem', 'challan_items', [
    ('Challan', 'challan', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "challan_id", nullable = false)']),
    ('Product', 'product', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "product_id")']),
    ('String', 'description', [col('description', False, 255)]),
    ('String', 'unit', [col('unit', True, 30)]),
    ('BigDecimal', 'quantity', [col('quantity', False, precision=(14, 2))]),
], imports=['jakarta.persistence.Column', 'jakarta.persistence.FetchType', 'jakarta.persistence.JoinColumn',
            'jakarta.persistence.ManyToOne', 'com.solverbd.billchallan.product.Product', 'java.math.BigDecimal'])

# ---------------- finance: money receipts ----------------
gen_entity('finance', 'MoneyReceipt', 'money_receipts', [
    ('String', 'receiptNo', [col('receipt_no', False, 40)]),
    ('LocalDate', 'receiptDate', [col('receipt_date', False)]),
    ('Party', 'party', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "party_id", nullable = false)']),
    ('BigDecimal', 'amount', [col('amount', False, precision=(14, 2))]),
    ('String', 'paymentMethod', [col('payment_method', False, 30)]),
    ('String', 'referenceNo', [col('reference_no', True, 80)]),
    ('String', 'notes', [col('notes', True, 500)]),
    ('boolean', 'locked', [col('locked', False)]),
    ('Long', 'preparedById', [col('prepared_by_id')]),
    ('SignatureAuthority', 'authorizedBy', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "authorized_by_id")']),
    ('List<MoneyReceiptAllocation>', 'allocations', ['@OneToMany(mappedBy = "receipt", cascade = CascadeType.ALL, orphanRemoval = true)']),
], imports=['jakarta.persistence.CascadeType', 'jakarta.persistence.Column', 'jakarta.persistence.FetchType',
            'jakarta.persistence.JoinColumn', 'jakarta.persistence.ManyToOne', 'jakarta.persistence.OneToMany',
            'com.solverbd.billchallan.party.Party', 'com.solverbd.billchallan.settings.SignatureAuthority',
            'java.math.BigDecimal', 'java.time.LocalDate', 'java.util.ArrayList', 'java.util.List'])

gen_entity('finance', 'MoneyReceiptAllocation', 'money_receipt_allocations', [
    ('MoneyReceipt', 'receipt', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "receipt_id", nullable = false)']),
    ('Bill', 'bill', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "bill_id", nullable = false)']),
    ('BigDecimal', 'amount', [col('amount', False, precision=(14, 2))]),
], imports=['jakarta.persistence.Column', 'jakarta.persistence.FetchType', 'jakarta.persistence.JoinColumn',
            'jakarta.persistence.ManyToOne', 'com.solverbd.billchallan.sales.Bill', 'java.math.BigDecimal'])

# ---------------- parcels ----------------
gen_entity('parcel', 'Parcel', 'parcels', [
    ('String', 'parcelNo', [col('parcel_no', False, 40)]),
    ('LocalDate', 'parcelDate', [col('parcel_date', False)]),
    ('Party', 'party', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "party_id", nullable = false)']),
    ('String', 'description', [col('description', True, 500)]),
    ('BigDecimal', 'quantity', [col('quantity', False, precision=(14, 2))]),
    ('BigDecimal', 'weight', [col('weight', False, precision=(14, 2))]),
    ('BigDecimal', 'amount', [col('amount', False, precision=(14, 2))]),
    ('String', 'status', [col('status', False, 20)]),
    ('LocalDate', 'deliveryDate', [col('delivery_date')]),
    ('String', 'receivedBy', [col('received_by', True, 120)]),
    ('String', 'notes', [col('notes', True, 500)]),
], imports=['jakarta.persistence.Column', 'jakarta.persistence.FetchType', 'jakarta.persistence.JoinColumn',
            'jakarta.persistence.ManyToOne', 'com.solverbd.billchallan.party.Party', 'java.math.BigDecimal',
            'java.time.LocalDate'])

gen_entity('parcel', 'ParcelReturn', 'parcel_returns', [
    ('String', 'returnNo', [col('return_no', False, 40)]),
    ('LocalDate', 'returnDate', [col('return_date', False)]),
    ('Parcel', 'parcel', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "parcel_id")']),
    ('Party', 'party', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "party_id", nullable = false)']),
    ('BigDecimal', 'quantity', [col('quantity', False, precision=(14, 2))]),
    ('BigDecimal', 'amount', [col('amount', False, precision=(14, 2))]),
    ('String', 'reason', [col('reason', True, 500)]),
    ('String', 'status', [col('status', False, 20)]),
], imports=['jakarta.persistence.Column', 'jakarta.persistence.FetchType', 'jakarta.persistence.JoinColumn',
            'jakarta.persistence.ManyToOne', 'com.solverbd.billchallan.party.Party', 'java.math.BigDecimal',
            'java.time.LocalDate'])

# ---------------- returns: sales returns ----------------
gen_entity('salesreturn', 'SalesReturn', 'sales_returns', [
    ('String', 'returnNo', [col('return_no', False, 40)]),
    ('LocalDate', 'returnDate', [col('return_date', False)]),
    ('Bill', 'bill', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "bill_id")']),
    ('Party', 'party', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "party_id", nullable = false)']),
    ('String', 'reason', [col('reason', True, 500)]),
    ('BigDecimal', 'subtotal', [col('subtotal', False, precision=(14, 2))]),
    ('BigDecimal', 'totalAmount', [col('total_amount', False, precision=(14, 2))]),
    ('String', 'refundMethod', [col('refund_method', False, 30)]),
    ('List<SalesReturnItem>', 'items', ['@OneToMany(mappedBy = "salesReturn", cascade = CascadeType.ALL, orphanRemoval = true)']),
], imports=['jakarta.persistence.CascadeType', 'jakarta.persistence.Column', 'jakarta.persistence.FetchType',
            'jakarta.persistence.JoinColumn', 'jakarta.persistence.ManyToOne', 'jakarta.persistence.OneToMany',
            'com.solverbd.billchallan.sales.Bill', 'com.solverbd.billchallan.party.Party',
            'java.math.BigDecimal', 'java.time.LocalDate', 'java.util.ArrayList', 'java.util.List'])

gen_entity('salesreturn', 'SalesReturnItem', 'sales_return_items', [
    ('SalesReturn', 'salesReturn', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "sales_return_id", nullable = false)']),
    ('Product', 'product', ['@ManyToOne(fetch = FetchType.LAZY)', '@JoinColumn(name = "product_id", nullable = false)']),
    ('String', 'description', [col('description', False, 255)]),
    ('String', 'unit', [col('unit', True, 30)]),
    ('BigDecimal', 'quantity', [col('quantity', False, precision=(14, 2))]),
    ('BigDecimal', 'unitPrice', [col('unit_price', False, precision=(14, 2))]),
    ('BigDecimal', 'lineTotal', [col('line_total', False, precision=(14, 2))]),
], imports=['jakarta.persistence.Column', 'jakarta.persistence.FetchType', 'jakarta.persistence.JoinColumn',
            'jakarta.persistence.ManyToOne', 'com.solverbd.billchallan.product.Product', 'java.math.BigDecimal'])


print("entities generated")

