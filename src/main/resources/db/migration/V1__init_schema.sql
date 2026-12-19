-- Solver Bill Challan - initial schema (MySQL, also H2 MODE=MySQL compatible)

CREATE TABLE roles (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    code VARCHAR(40) NOT NULL,
    description VARCHAR(255),
    uuid CHAR(36) NOT NULL,
    created_by VARCHAR(150),
    created_at TIMESTAMP NULL,
    updated_by VARCHAR(150),
    updated_at TIMESTAMP NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT uk_roles_code UNIQUE (code),
    CONSTRAINT uk_roles_uuid UNIQUE (uuid)
);

CREATE TABLE permissions (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(80) NOT NULL,
    name VARCHAR(120) NOT NULL,
    menu_group VARCHAR(60),
    description VARCHAR(255),
    uuid CHAR(36) NOT NULL,
    created_by VARCHAR(150),
    created_at TIMESTAMP NULL,
    updated_by VARCHAR(150),
    updated_at TIMESTAMP NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT uk_permissions_code UNIQUE (code),
    CONSTRAINT uk_permissions_uuid UNIQUE (uuid)
);

CREATE TABLE role_permissions (
    role_id BIGINT NOT NULL,
    permission_id BIGINT NOT NULL,
    PRIMARY KEY (role_id, permission_id),
    CONSTRAINT fk_rp_role FOREIGN KEY (role_id) REFERENCES roles (id) ON DELETE CASCADE,
    CONSTRAINT fk_rp_permission FOREIGN KEY (permission_id) REFERENCES permissions (id) ON DELETE CASCADE
);

CREATE TABLE users (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(60) NOT NULL,
    email VARCHAR(120) NOT NULL,
    password_hash VARCHAR(100) NOT NULL,
    full_name VARCHAR(120) NOT NULL,
    user_code VARCHAR(40) NOT NULL,
    phone VARCHAR(30),
    role_id BIGINT NOT NULL,
    must_change_password BOOLEAN NOT NULL DEFAULT FALSE,
    last_login_at TIMESTAMP NULL,
    uuid CHAR(36) NOT NULL,
    created_by VARCHAR(150),
    created_at TIMESTAMP NULL,
    updated_by VARCHAR(150),
    updated_at TIMESTAMP NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT uk_users_username UNIQUE (username),
    CONSTRAINT uk_users_email UNIQUE (email),
    CONSTRAINT uk_users_user_code UNIQUE (user_code),
    CONSTRAINT uk_users_uuid UNIQUE (uuid),
    CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles (id)
);
CREATE INDEX idx_users_role ON users (role_id);

CREATE TABLE app_settings (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    company_name VARCHAR(150) NOT NULL,
    company_address VARCHAR(255),
    company_phone VARCHAR(60),
    company_email VARCHAR(120),
    logo_path VARCHAR(255),
    currency VARCHAR(10) NOT NULL DEFAULT 'BDT',
    default_vat_percent DECIMAL(6,2) NOT NULL DEFAULT 0,
    default_ait_percent DECIMAL(6,2) NOT NULL DEFAULT 0,
    bank_details VARCHAR(500),
    terms_and_conditions VARCHAR(1000),
    invoice_footer VARCHAR(255),
    uuid CHAR(36) NOT NULL,
    created_by VARCHAR(150),
    created_at TIMESTAMP NULL,
    updated_by VARCHAR(150),
    updated_at TIMESTAMP NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT uk_settings_uuid UNIQUE (uuid)
);

CREATE TABLE signature_authorities (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    designation VARCHAR(120),
    authority_type VARCHAR(30) NOT NULL,
    phone VARCHAR(30),
    email VARCHAR(120),
    signature_path VARCHAR(255),
    display_order INT NOT NULL DEFAULT 0,
    uuid CHAR(36) NOT NULL,
    created_by VARCHAR(150),
    created_at TIMESTAMP NULL,
    updated_by VARCHAR(150),
    updated_at TIMESTAMP NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT uk_signature_uuid UNIQUE (uuid)
);
CREATE INDEX idx_signature_type ON signature_authorities (authority_type);

CREATE TABLE parties (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(40) NOT NULL,
    name VARCHAR(150) NOT NULL,
    party_type VARCHAR(20) NOT NULL,
    contact_person VARCHAR(120),
    phone VARCHAR(30),
    email VARCHAR(120),
    address VARCHAR(255),
    district VARCHAR(80),
    group_name VARCHAR(80),
    opening_balance DECIMAL(14,2) NOT NULL DEFAULT 0,
    uuid CHAR(36) NOT NULL,
    created_by VARCHAR(150),
    created_at TIMESTAMP NULL,
    updated_by VARCHAR(150),
    updated_at TIMESTAMP NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT uk_parties_code UNIQUE (code),
    CONSTRAINT uk_parties_uuid UNIQUE (uuid)
);
CREATE INDEX idx_parties_name ON parties (name);
CREATE INDEX idx_parties_type ON parties (party_type);

CREATE TABLE suppliers (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(40) NOT NULL,
    name VARCHAR(150) NOT NULL,
    contact_person VARCHAR(120),
    phone VARCHAR(30),
    email VARCHAR(120),
    address VARCHAR(255),
    category VARCHAR(80),
    opening_balance DECIMAL(14,2) NOT NULL DEFAULT 0,
    uuid CHAR(36) NOT NULL,
    created_by VARCHAR(150),
    created_at TIMESTAMP NULL,
    updated_by VARCHAR(150),
    updated_at TIMESTAMP NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT uk_suppliers_code UNIQUE (code),
    CONSTRAINT uk_suppliers_uuid UNIQUE (uuid)
);
CREATE INDEX idx_suppliers_name ON suppliers (name);

CREATE TABLE products (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(40) NOT NULL,
    name VARCHAR(160) NOT NULL,
    category VARCHAR(80),
    brand VARCHAR(80),
    unit VARCHAR(30) NOT NULL DEFAULT 'Pcs',
    description VARCHAR(255),
    purchase_price DECIMAL(14,2) NOT NULL DEFAULT 0,
    sale_price DECIMAL(14,2) NOT NULL DEFAULT 0,
    stock_qty DECIMAL(14,2) NOT NULL DEFAULT 0,
    reorder_level DECIMAL(14,2) NOT NULL DEFAULT 0,
    uuid CHAR(36) NOT NULL,
    created_by VARCHAR(150),
    created_at TIMESTAMP NULL,
    updated_by VARCHAR(150),
    updated_at TIMESTAMP NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT uk_products_code UNIQUE (code),
    CONSTRAINT uk_products_uuid UNIQUE (uuid)
);
CREATE INDEX idx_products_name ON products (name);
CREATE INDEX idx_products_category ON products (category);

CREATE TABLE stock_movements (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    product_id BIGINT NOT NULL,
    movement_type VARCHAR(30) NOT NULL,
    quantity DECIMAL(14,2) NOT NULL,
    unit_cost DECIMAL(14,2) NOT NULL DEFAULT 0,
    reference_type VARCHAR(30),
    reference_no VARCHAR(60),
    movement_date DATE NOT NULL,
    note VARCHAR(255),
    uuid CHAR(36) NOT NULL,
    created_by VARCHAR(150),
    created_at TIMESTAMP NULL,
    updated_by VARCHAR(150),
    updated_at TIMESTAMP NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT uk_stock_movement_uuid UNIQUE (uuid),
    CONSTRAINT fk_stock_movement_product FOREIGN KEY (product_id) REFERENCES products (id)
);
CREATE INDEX idx_stock_movement_product ON stock_movements (product_id);
CREATE INDEX idx_stock_movement_date ON stock_movements (movement_date);

CREATE TABLE quotations (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    quotation_no VARCHAR(40) NOT NULL,
    quotation_date DATE NOT NULL,
    party_id BIGINT NOT NULL,
    valid_until DATE,
    status VARCHAR(20) NOT NULL,
    subject VARCHAR(200),
    vat_type VARCHAR(20) NOT NULL DEFAULT 'NONE',
    vat_percent DECIMAL(6,2) NOT NULL DEFAULT 0,
    subtotal DECIMAL(14,2) NOT NULL DEFAULT 0,
    discount DECIMAL(14,2) NOT NULL DEFAULT 0,
    vat_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
    total_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
    notes VARCHAR(1000),
    prepared_by_id BIGINT,
    authorized_by_id BIGINT,
    uuid CHAR(36) NOT NULL,
    created_by VARCHAR(150),
    created_at TIMESTAMP NULL,
    updated_by VARCHAR(150),
    updated_at TIMESTAMP NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT uk_quotations_no UNIQUE (quotation_no),
    CONSTRAINT uk_quotations_uuid UNIQUE (uuid),
    CONSTRAINT fk_quotations_party FOREIGN KEY (party_id) REFERENCES parties (id),
    CONSTRAINT fk_quotations_authorized FOREIGN KEY (authorized_by_id) REFERENCES signature_authorities (id)
);
CREATE INDEX idx_quotations_party ON quotations (party_id);
CREATE INDEX idx_quotations_date ON quotations (quotation_date);

CREATE TABLE quotation_items (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    quotation_id BIGINT NOT NULL,
    product_id BIGINT,
    description VARCHAR(255) NOT NULL,
    unit VARCHAR(30),
    quantity DECIMAL(14,2) NOT NULL,
    unit_price DECIMAL(14,2) NOT NULL,
    discount DECIMAL(14,2) NOT NULL DEFAULT 0,
    line_total DECIMAL(14,2) NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    uuid CHAR(36) NOT NULL,
    created_by VARCHAR(150),
    created_at TIMESTAMP NULL,
    updated_by VARCHAR(150),
    updated_at TIMESTAMP NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT uk_quotation_items_uuid UNIQUE (uuid),
    CONSTRAINT fk_quotation_items_quotation FOREIGN KEY (quotation_id) REFERENCES quotations (id) ON DELETE CASCADE,
    CONSTRAINT fk_quotation_items_product FOREIGN KEY (product_id) REFERENCES products (id)
);
CREATE INDEX idx_quotation_items_quotation ON quotation_items (quotation_id);

CREATE TABLE bills (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    bill_no VARCHAR(40) NOT NULL,
    bill_date DATE NOT NULL,
    party_id BIGINT NOT NULL,
    work_order_id BIGINT,
    quotation_id BIGINT,
    bill_type VARCHAR(30) NOT NULL DEFAULT 'GENERAL',
    vat_type VARCHAR(20) NOT NULL DEFAULT 'NONE',
    vat_percent DECIMAL(6,2) NOT NULL DEFAULT 0,
    ait_percent DECIMAL(6,2) NOT NULL DEFAULT 0,
    subtotal DECIMAL(14,2) NOT NULL DEFAULT 0,
    discount DECIMAL(14,2) NOT NULL DEFAULT 0,
    vat_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
    ait_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
    total_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
    paid_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
    due_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
    status VARCHAR(20) NOT NULL DEFAULT 'UNPAID',
    locked BOOLEAN NOT NULL DEFAULT FALSE,
    notes VARCHAR(1000),
    prepared_by_id BIGINT,
    authorized_by_id BIGINT,
    uuid CHAR(36) NOT NULL,
    created_by VARCHAR(150),
    created_at TIMESTAMP NULL,
    updated_by VARCHAR(150),
    updated_at TIMESTAMP NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT uk_bills_no UNIQUE (bill_no),
    CONSTRAINT uk_bills_uuid UNIQUE (uuid),
    CONSTRAINT fk_bills_party FOREIGN KEY (party_id) REFERENCES parties (id),
    CONSTRAINT fk_bills_quotation FOREIGN KEY (quotation_id) REFERENCES quotations (id),
    CONSTRAINT fk_bills_authorized FOREIGN KEY (authorized_by_id) REFERENCES signature_authorities (id)
);
CREATE INDEX idx_bills_party ON bills (party_id);
CREATE INDEX idx_bills_date ON bills (bill_date);
CREATE INDEX idx_bills_status ON bills (status);
CREATE INDEX idx_bills_work_order ON bills (work_order_id);

CREATE TABLE bill_items (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    bill_id BIGINT NOT NULL,
    product_id BIGINT,
    description VARCHAR(255) NOT NULL,
    unit VARCHAR(30),
    quantity DECIMAL(14,2) NOT NULL,
    unit_price DECIMAL(14,2) NOT NULL,
    discount DECIMAL(14,2) NOT NULL DEFAULT 0,
    line_total DECIMAL(14,2) NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    uuid CHAR(36) NOT NULL,
    created_by VARCHAR(150),
    created_at TIMESTAMP NULL,
    updated_by VARCHAR(150),
    updated_at TIMESTAMP NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT uk_bill_items_uuid UNIQUE (uuid),
    CONSTRAINT fk_bill_items_bill FOREIGN KEY (bill_id) REFERENCES bills (id) ON DELETE CASCADE,
    CONSTRAINT fk_bill_items_product FOREIGN KEY (product_id) REFERENCES products (id)
);
CREATE INDEX idx_bill_items_bill ON bill_items (bill_id);
CREATE INDEX idx_bill_items_product ON bill_items (product_id);

CREATE TABLE work_orders (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    work_order_no VARCHAR(40) NOT NULL,
    work_order_date DATE NOT NULL,
    party_id BIGINT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description VARCHAR(1000),
    file_path VARCHAR(255),
    file_name VARCHAR(255),
    status VARCHAR(20) NOT NULL DEFAULT 'OPEN',
    expected_delivery_date DATE,
    notes VARCHAR(500),
    prepared_by_id BIGINT,
    authorized_by_id BIGINT,
    uuid CHAR(36) NOT NULL,
    created_by VARCHAR(150),
    created_at TIMESTAMP NULL,
    updated_by VARCHAR(150),
    updated_at TIMESTAMP NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT uk_work_orders_no UNIQUE (work_order_no),
    CONSTRAINT uk_work_orders_uuid UNIQUE (uuid),
    CONSTRAINT fk_work_orders_party FOREIGN KEY (party_id) REFERENCES parties (id),
    CONSTRAINT fk_work_orders_authorized FOREIGN KEY (authorized_by_id) REFERENCES signature_authorities (id)
);
CREATE INDEX idx_work_orders_party ON work_orders (party_id);
CREATE INDEX idx_work_orders_date ON work_orders (work_order_date);

CREATE TABLE challans (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    challan_no VARCHAR(40) NOT NULL,
    challan_date DATE NOT NULL,
    bill_id BIGINT,
    party_id BIGINT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'DELIVERED',
    delivery_note VARCHAR(500),
    received_by VARCHAR(120),
    uuid CHAR(36) NOT NULL,
    created_by VARCHAR(150),
    created_at TIMESTAMP NULL,
    updated_by VARCHAR(150),
    updated_at TIMESTAMP NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT uk_challans_no UNIQUE (challan_no),
    CONSTRAINT uk_challans_uuid UNIQUE (uuid),
    CONSTRAINT fk_challans_bill FOREIGN KEY (bill_id) REFERENCES bills (id),
    CONSTRAINT fk_challans_party FOREIGN KEY (party_id) REFERENCES parties (id)
);
CREATE INDEX idx_challans_party ON challans (party_id);
CREATE INDEX idx_challans_date ON challans (challan_date);
CREATE INDEX idx_challans_bill ON challans (bill_id);

CREATE TABLE challan_items (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    challan_id BIGINT NOT NULL,
    product_id BIGINT,
    description VARCHAR(255) NOT NULL,
    unit VARCHAR(30),
    quantity DECIMAL(14,2) NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    uuid CHAR(36) NOT NULL,
    created_by VARCHAR(150),
    created_at TIMESTAMP NULL,
    updated_by VARCHAR(150),
    updated_at TIMESTAMP NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT uk_challan_items_uuid UNIQUE (uuid),
    CONSTRAINT fk_challan_items_challan FOREIGN KEY (challan_id) REFERENCES challans (id) ON DELETE CASCADE,
    CONSTRAINT fk_challan_items_product FOREIGN KEY (product_id) REFERENCES products (id)
);
CREATE INDEX idx_challan_items_challan ON challan_items (challan_id);

CREATE TABLE money_receipts (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    receipt_no VARCHAR(40) NOT NULL,
    receipt_date DATE NOT NULL,
    party_id BIGINT NOT NULL,
    amount DECIMAL(14,2) NOT NULL,
    payment_method VARCHAR(30) NOT NULL DEFAULT 'CASH',
    reference_no VARCHAR(80),
    notes VARCHAR(500),
    locked BOOLEAN NOT NULL DEFAULT FALSE,
    prepared_by_id BIGINT,
    authorized_by_id BIGINT,
    uuid CHAR(36) NOT NULL,
    created_by VARCHAR(150),
    created_at TIMESTAMP NULL,
    updated_by VARCHAR(150),
    updated_at TIMESTAMP NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT uk_money_receipts_no UNIQUE (receipt_no),
    CONSTRAINT uk_money_receipts_uuid UNIQUE (uuid),
    CONSTRAINT fk_money_receipts_party FOREIGN KEY (party_id) REFERENCES parties (id),
    CONSTRAINT fk_money_receipts_authorized FOREIGN KEY (authorized_by_id) REFERENCES signature_authorities (id)
);
CREATE INDEX idx_money_receipts_party ON money_receipts (party_id);
CREATE INDEX idx_money_receipts_date ON money_receipts (receipt_date);

CREATE TABLE money_receipt_allocations (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    receipt_id BIGINT NOT NULL,
    bill_id BIGINT NOT NULL,
    amount DECIMAL(14,2) NOT NULL,
    uuid CHAR(36) NOT NULL,
    created_by VARCHAR(150),
    created_at TIMESTAMP NULL,
    updated_by VARCHAR(150),
    updated_at TIMESTAMP NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT uk_mr_alloc_uuid UNIQUE (uuid),
    CONSTRAINT fk_mr_alloc_receipt FOREIGN KEY (receipt_id) REFERENCES money_receipts (id) ON DELETE CASCADE,
    CONSTRAINT fk_mr_alloc_bill FOREIGN KEY (bill_id) REFERENCES bills (id)
);
CREATE INDEX idx_mr_alloc_receipt ON money_receipt_allocations (receipt_id);
CREATE INDEX idx_mr_alloc_bill ON money_receipt_allocations (bill_id);

CREATE TABLE parcels (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    parcel_no VARCHAR(40) NOT NULL,
    parcel_date DATE NOT NULL,
    party_id BIGINT NOT NULL,
    description VARCHAR(500),
    quantity DECIMAL(14,2) NOT NULL DEFAULT 1,
    weight DECIMAL(14,2) NOT NULL DEFAULT 0,
    amount DECIMAL(14,2) NOT NULL DEFAULT 0,
    status VARCHAR(20) NOT NULL DEFAULT 'IN_STOCK',
    delivery_date DATE,
    received_by VARCHAR(120),
    notes VARCHAR(500),
    uuid CHAR(36) NOT NULL,
    created_by VARCHAR(150),
    created_at TIMESTAMP NULL,
    updated_by VARCHAR(150),
    updated_at TIMESTAMP NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT uk_parcels_no UNIQUE (parcel_no),
    CONSTRAINT uk_parcels_uuid UNIQUE (uuid),
    CONSTRAINT fk_parcels_party FOREIGN KEY (party_id) REFERENCES parties (id)
);
CREATE INDEX idx_parcels_party ON parcels (party_id);
CREATE INDEX idx_parcels_date ON parcels (parcel_date);

CREATE TABLE parcel_returns (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    return_no VARCHAR(40) NOT NULL,
    return_date DATE NOT NULL,
    parcel_id BIGINT,
    party_id BIGINT NOT NULL,
    quantity DECIMAL(14,2) NOT NULL,
    amount DECIMAL(14,2) NOT NULL DEFAULT 0,
    reason VARCHAR(500),
    status VARCHAR(20) NOT NULL DEFAULT 'RECEIVED',
    uuid CHAR(36) NOT NULL,
    created_by VARCHAR(150),
    created_at TIMESTAMP NULL,
    updated_by VARCHAR(150),
    updated_at TIMESTAMP NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT uk_parcel_returns_no UNIQUE (return_no),
    CONSTRAINT uk_parcel_returns_uuid UNIQUE (uuid),
    CONSTRAINT fk_parcel_returns_parcel FOREIGN KEY (parcel_id) REFERENCES parcels (id),
    CONSTRAINT fk_parcel_returns_party FOREIGN KEY (party_id) REFERENCES parties (id)
);
CREATE INDEX idx_parcel_returns_party ON parcel_returns (party_id);
CREATE INDEX idx_parcel_returns_date ON parcel_returns (return_date);

CREATE TABLE sales_returns (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    return_no VARCHAR(40) NOT NULL,
    return_date DATE NOT NULL,
    bill_id BIGINT,
    party_id BIGINT NOT NULL,
    reason VARCHAR(500),
    subtotal DECIMAL(14,2) NOT NULL DEFAULT 0,
    total_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
    refund_method VARCHAR(30) NOT NULL DEFAULT 'CREDIT_NOTE',
    uuid CHAR(36) NOT NULL,
    created_by VARCHAR(150),
    created_at TIMESTAMP NULL,
    updated_by VARCHAR(150),
    updated_at TIMESTAMP NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT uk_sales_returns_no UNIQUE (return_no),
    CONSTRAINT uk_sales_returns_uuid UNIQUE (uuid),
    CONSTRAINT fk_sales_returns_bill FOREIGN KEY (bill_id) REFERENCES bills (id),
    CONSTRAINT fk_sales_returns_party FOREIGN KEY (party_id) REFERENCES parties (id)
);
CREATE INDEX idx_sales_returns_party ON sales_returns (party_id);
CREATE INDEX idx_sales_returns_date ON sales_returns (return_date);

CREATE TABLE sales_return_items (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    sales_return_id BIGINT NOT NULL,
    product_id BIGINT NOT NULL,
    description VARCHAR(255) NOT NULL,
    unit VARCHAR(30),
    quantity DECIMAL(14,2) NOT NULL,
    unit_price DECIMAL(14,2) NOT NULL,
    line_total DECIMAL(14,2) NOT NULL,
    uuid CHAR(36) NOT NULL,
    created_by VARCHAR(150),
    created_at TIMESTAMP NULL,
    updated_by VARCHAR(150),
    updated_at TIMESTAMP NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT uk_sales_return_items_uuid UNIQUE (uuid),
    CONSTRAINT fk_sales_return_items_return FOREIGN KEY (sales_return_id) REFERENCES sales_returns (id) ON DELETE CASCADE,
    CONSTRAINT fk_sales_return_items_product FOREIGN KEY (product_id) REFERENCES products (id)
);
CREATE INDEX idx_sales_return_items_return ON sales_return_items (sales_return_id);

CREATE TABLE number_sequences (
    prefix_key VARCHAR(30) NOT NULL,
    series_year INT NOT NULL,
    last_number INT NOT NULL DEFAULT 0,
    PRIMARY KEY (prefix_key, series_year)
);

CREATE TABLE audit_events (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    entity_type VARCHAR(60) NOT NULL,
    entity_id BIGINT,
    reference_no VARCHAR(60),
    action VARCHAR(40) NOT NULL,
    performed_by VARCHAR(150),
    details VARCHAR(500),
    created_at TIMESTAMP NULL
);
CREATE INDEX idx_audit_entity ON audit_events (entity_type, entity_id);
