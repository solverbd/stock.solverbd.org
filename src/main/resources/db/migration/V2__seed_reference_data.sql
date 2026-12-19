-- Seed roles and permissions. Users and settings are created by DataInitializer / app settings screen.

INSERT INTO roles (id, name, code, description, uuid, created_by, created_at, is_active) VALUES
 (1, 'Super Admin', 'SUPER_ADMIN', 'Full access including unlock permission', '11111111-1111-1111-1111-111111111111', 'system', CURRENT_TIMESTAMP, TRUE),
 (2, 'Admin', 'ADMIN', 'Manage everything except unlock', '22222222-2222-2222-2222-222222222222', 'system', CURRENT_TIMESTAMP, TRUE),
 (3, 'Operator', 'OPERATOR', 'Day-to-day billing operator', '33333333-3333-3333-3333-333333333333', 'system', CURRENT_TIMESTAMP, TRUE);

INSERT INTO permissions (id, code, name, menu_group, description, uuid, created_by, created_at, is_active) VALUES
 (1, 'dashboard.view', 'View Dashboard', 'Dashboard', 'Access dashboard and summary widgets', 'a0000000-0000-0000-0000-000000000001', 'system', CURRENT_TIMESTAMP, TRUE),
 (2, 'settings.manage', 'Manage Settings', 'Settings', 'Company profile, VAT defaults and document prefixes', 'a0000000-0000-0000-0000-000000000002', 'system', CURRENT_TIMESTAMP, TRUE),
 (3, 'users.manage', 'Manage Users', 'Administration', 'Create, edit and deactivate users', 'a0000000-0000-0000-0000-000000000003', 'system', CURRENT_TIMESTAMP, TRUE),
 (4, 'roles.manage', 'Manage Roles & Permissions', 'Administration', 'Decide which role gets which permission', 'a0000000-0000-0000-0000-000000000004', 'system', CURRENT_TIMESTAMP, TRUE),
 (5, 'parties.manage', 'Manage Factories & Clients', 'Master Data', 'Factory and client master records', 'a0000000-0000-0000-0000-000000000005', 'system', CURRENT_TIMESTAMP, TRUE),
 (6, 'suppliers.manage', 'Manage Suppliers', 'Master Data', 'Supplier master records', 'a0000000-0000-0000-0000-000000000006', 'system', CURRENT_TIMESTAMP, TRUE),
 (7, 'products.manage', 'Manage Products & Stock', 'Master Data', 'Product catalogue and stock adjustments', 'a0000000-0000-0000-0000-000000000007', 'system', CURRENT_TIMESTAMP, TRUE),
 (8, 'parcels.manage', 'Manage Parcels', 'Operations', 'Parcel dispatch records', 'a0000000-0000-0000-0000-000000000008', 'system', CURRENT_TIMESTAMP, TRUE),
 (9, 'quotations.manage', 'Manage Quotations', 'Sales', 'Create and manage quotations', 'a0000000-0000-0000-0000-000000000009', 'system', CURRENT_TIMESTAMP, TRUE),
 (10, 'work_orders.manage', 'Manage Work Orders', 'Sales', 'Work order files and tracking', 'a0000000-0000-0000-0000-000000000010', 'system', CURRENT_TIMESTAMP, TRUE),
 (11, 'bills.manage', 'Manage Bills & Challans', 'Sales', 'Create bills with work order and auto challan', 'a0000000-0000-0000-0000-000000000011', 'system', CURRENT_TIMESTAMP, TRUE),
 (12, 'bills.unlock', 'Unlock Bills', 'Security', 'Unlock a locked bill or money receipt for correction', 'a0000000-0000-0000-0000-000000000012', 'system', CURRENT_TIMESTAMP, TRUE),
 (13, 'money_receipts.manage', 'Manage Money Receipts', 'Finance', 'Record collections and allocate to bills', 'a0000000-0000-0000-0000-000000000013', 'system', CURRENT_TIMESTAMP, TRUE),
 (14, 'sales_returns.manage', 'Manage Sales Returns', 'Sales', 'Record sales returns and restock', 'a0000000-0000-0000-0000-000000000014', 'system', CURRENT_TIMESTAMP, TRUE),
 (15, 'parcel_returns.manage', 'Manage Parcel Returns', 'Operations', 'Record parcel returns', 'a0000000-0000-0000-0000-000000000015', 'system', CURRENT_TIMESTAMP, TRUE),
 (16, 'authorizations.manage', 'Manage Authorization Signatures', 'Administration', 'Preparer, checker and authorizer directory with signatures', 'a0000000-0000-0000-0000-000000000016', 'system', CURRENT_TIMESTAMP, TRUE),
 (17, 'reports.view', 'View Reports', 'Reports', 'Access all operational and financial reports', 'a0000000-0000-0000-0000-000000000017', 'system', CURRENT_TIMESTAMP, TRUE);

-- Super Admin: every permission
INSERT INTO role_permissions (role_id, permission_id)
SELECT 1, id FROM permissions;

-- Admin: every permission except unlock
INSERT INTO role_permissions (role_id, permission_id)
SELECT 2, id FROM permissions WHERE code NOT IN ('bills.unlock');

-- Operator: day-to-day billing and reports
INSERT INTO role_permissions (role_id, permission_id)
SELECT 3, id FROM permissions WHERE code IN ('dashboard.view','parties.manage','products.manage','parcels.manage','quotations.manage','work_orders.manage','bills.manage','money_receipts.manage','reports.view');
