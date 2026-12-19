# Solver Bill & Challan — Java (Spring Boot) Edition

This is the **Java 17 / Spring Boot 3.2 / Spring Data JPA / Spring Security / MySQL + Flyway / Thymeleaf + AJAX + Bootstrap 5** re-implementation of the legacy Laravel billing project. Only the agreed feature set is implemented; the original Laravel code under the repository root is kept untouched as the reference for business logic.

## 1. Tech stack

| Concern | Choice |
|---|---|
| Language / runtime | Java 17 |
| Framework | Spring Boot 3.2.5 (Spring MVC, Spring Security 6, Spring Data JPA 3.2, Bean Validation) |
| Database | MySQL 8 (production) with Flyway migrations; H2 (MySQL compatibility mode) for local dev/tests |
| View layer | Thymeleaf server-side shells + vanilla JS (fetch/AJAX) calling a REST API |
| UI assets | Bootstrap 5.3.3, Bootstrap Icons 1.11.3, Chart.js 4.4.1 (vendored locally under `src/main/resources/static/vendor`, no CDN needed) |
| Build | Maven (`pom.xml`), packaged as a single executable jar |
| Containerisation | Multi-stage `Dockerfile` + `docker-compose.yml` (MySQL + app) |

## 2. Architecture

Modular monolith, one package per feature:

```
com.solverbd.billchallan
├── BillChallanApplication.java
├── common/            BaseEntity, exceptions, PageResponse, SequenceService, TotalsCalculator, Money, FileStorageService, audit
├── config/            JpaAuditing, DataInitializer (Super Admin bootstrap), WebConfig (uploads static)
├── security/          SecurityConfig, AppUserPrincipal, AppUserDetailsService, CurrentUser
├── identity/          User, Role, Permission + services/DTOs/REST
├── settings/          AppSetting, SignatureAuthority + services/DTOs/REST
├── party/             Party (Factory / Client) + service/DTOs/REST + ledger
├── supplier/          Supplier + service/DTOs/REST
├── product/           Product, StockMovement + service/DTOs/REST
├── parcel/            Parcel, ParcelReturn + services/DTOs/REST
├── quotation/         Quotation, QuotationItem + service/DTOs/REST
├── sales/             WorkOrder, Bill, BillItem, Challan, ChallanItem + services/DTOs/REST
├── finance/           MoneyReceipt, MoneyReceiptAllocation + service/DTOs/REST
├── salesreturn/       SalesReturn, SalesReturnItem + service/DTOs/REST
├── report/            ReportService (sales, VAT/AIT, pending dues, party ledger, stock, profit) + REST
├── dashboard/         DashboardService (KPIs, trends, activity) + REST
└── web/               Page view controllers + REST controllers per feature
```

Every layer follows **Controller → Service → Repository**. JPA entities never leave the service layer: all API responses are DTO records under each feature's `dto` package.

### Base entity & audit
All entities extend `BaseEntity` (see `common/entity/BaseEntity.java`):
`id`, `uuid` (auto-generated), `createdBy`, `createdAt`, `updatedBy`, `updatedAt`, `isActive`.
Auditing is wired via `JpaAuditingConfig` (`AuditorAware` reads the logged-in username). Business documents use soft-delete (`isActive = false`).

### Numbering
`SequenceService.nextNumber(prefix)` produces `PREFIX-YYYY-NNNN` using the `number_sequences` table (`BILL`, `WO`, `CHN`, `QTN`, `MR`, `SR`, `PCL`, `PRTN`, `ADJ`).

### Money / VAT rules (mirrors legacy behaviour)
`TotalsCalculator` is the single source of truth for all documents:
- `subtotal = Σ qty × unitPrice`, `discount = Σ line discounts`, `netBase = subtotal − discount`
- VAT types: `NONE`, `VAT_ON_TOTAL` (VAT added on netBase), `AIT` (deducted at source from payable), `VAT_AIT` (both), `VAT_ON_PRODUCT` (embedded in price, not added)
- `totalAmount = netBase + VAT − AIT`
- VAT report classifies a bill as **settled (`vat_status = 1`)** when status is `PAID`/`dueAmount = 0`, else **pending (`0`)** — preserving the legacy `vat_deduct > 0 AND due_amount = 0` rule.

## 3. Features implemented (26-item scope)

1. **Authentication & sessions** — form login by username **or** email (`AppUserDetailsService`), logout, BCrypt.
2. **Roles & permissions** — 17 permissions seeded; menus and actions are permission-driven (`sec:authorize="hasAuthority('...')"` in Thymeleaf, `@PreAuthorize` on REST).
3. **Super Admin bootstrap** — created on first start from `app.admin.*` with every permission including `bills.unlock`.
4. **Admin role** — has all permissions except `bills.unlock`; non-super-admins cannot grant `bills.unlock` (guarded in `RoleService`).
5. **User management** — unique email + username, user code, role, activate/deactivate, password reset, change own password.
6. **Company settings** — company profile, logo upload, VAT/AIT defaults, bank details, T&C, invoice footer.
7. **Authorizers & signatures** — selectable PREPARER / CHECKER / AUTHORIZER directory with signature image upload (no approval workflow, per requirement).
8. **Parties** — factories/clients with code, balance summary, statement/ledger page.
9. **Suppliers** — supplier directory with opening balance.
10. **Products & stock** — catalogue with categories, sale/purchase price, reorder level, opening stock, stock adjustments (IN/OUT/SET), stock movement history.
11. **Parcels** — parcel dispatch register with statuses.
12. **Parcel returns** — returns linked to parcels with status.
13. **Quotations** — line items, VAT, statuses (DRAFT/SENT/ACCEPTED/REJECTED/EXPIRED), printable.
14. **Work orders** — standalone register with file upload (PDF/image/Doc/Excel ≤10 MB).
15. **Bill + Work Order on ONE page** — `/bills/new` and `/bills/{id}/edit` combine the bill form, work-order file upload (creates the work order automatically) and line items with **manual amounts**; products are optional per line.
16. **Auto challan** — creating a bill generates a delivery challan with the same items; the bill page links to the printable challan.
17. **Bill locking & unlock** — bills can be locked; only `bills.unlock` (Super Admin) can unlock or edit a locked bill. Cancelling restores stock and cancels the challan.
18. **Money receipts** — payments with method/reference, allocation against one or more due bills (over-allocation and cross-party allocation blocked), lock/unlock, cancel reverses allocations.
19. **Sales returns** — return items from a bill, stock restored; cancelling re-deducts stock.
20. **Reports** — sales, VAT/AIT (pending vs settled), pending dues, party ledger, stock valuation, profit (revenue − COGS from stock movements), CSV export.
21. **Interactive dashboard** — KPI cards, 12-month / 30-day trend chart, status doughnut, top parties, recent activity, low-stock alerts.
22. **Pagination, searching, filtering** — every list endpoint is paged (`page`, `size`) with search + filters; max page size 100.
23. **Consistent API error contract** — `ApiExceptionHandler` returns `{timestamp, status, code, message, fieldErrors[], path}` (400 `VALIDATION_FAILED`, 403 `ACCESS_DENIED`, 413 `FILE_TOO_LARGE`, 400 `BUSINESS_RULE_VIOLATION`, 409-ish domain codes).
24. **Server-side validation** — Jakarta Bean Validation on every request DTO plus domain guards in services.
25. **Audit trail** — `audit_events` table + `/settings/audit` page; bill/receipt lifecycle events are recorded.
26. **Docker Compose deployment** — MySQL 8 + app with health-checked startup and persistent volumes.

### Legacy-rule mapping notes
- Legacy `factories` → `parties` with `party_type = FACTORY`; clients → `CLIENT`.
- Legacy `old_bills` are represented by bills created via the unified bill page (bill types GENERAL/REPAIR/SERVICE/OTHER).
- " পার্সেজ/parcel " is implemented as the Parcel + Parcel Return registers (#11/#12).
- Pending dues = bills with `isActive = true`, `dueAmount > 0` (equivalent to legacy `due_amount > 0` & approved).
- Money receipt authorization = free-text `authorized_by` link to the authorizer directory; no approval flow.

## 4. Running locally

### Option A — Docker Compose (recommended for MySQL)
```bash
cp deploy.env.example .env   # change passwords, especially APP_ADMIN_PASSWORD
docker compose up -d --build
# App:   http://localhost:8080
# Login: superadmin / Admin@12345 (from .env)
```
MySQL data and uploaded files are persisted in named volumes (`mysql_data`, `uploads_data`). Flyway runs on startup (`V1__init_schema.sql`, `V2__seed_reference_data.sql`).

### Option B — Local run with H2 (dev profile, no MySQL needed)
```bash
mvn spring-boot:run        # dev profile is the default; H2 file DB in ./data, uploads in ./uploads
```
Or build the jar: `mvn clean package && java -jar target/bill-challan-1.0.0.jar`.

### Option C — Development without Maven (this sandbox)
The sandbox has no Maven binary; `tools/dev.sh` compiles with ECJ and runs the app:
```bash
tools/dev.sh restart      # compile + start on :18080 (H2 dev profile)
tools/dev.sh stop
tools/test.sh             # compile main+test and run the JUnit 5 suite (H2 test profile)
```

### Production notes (`prod` profile)
- `spring.jpa.hibernate.ddl-auto=validate` — **never** update; schema is owned by Flyway. Never edit an applied migration; add a new `V3__...sql`.
- Configure `DB_HOST/DB_PORT/DB_NAME/DB_USER/DB_PASSWORD` and `APP_ADMIN_*` environment variables.
- Uploaded files live in `APP_UPLOAD_DIR` (mounted volume in compose) and are served at `/uploads/**` to authenticated users only.

## 5. Default credentials & seeding
- Roles seeded by `V2__seed_reference_data.sql`: `SUPER_ADMIN`, `ADMIN` (all except unlock), `OPERATOR` (billing subset).
- The first Super Admin is created by `DataInitializer` on first start when the `users` table is empty:
  `superadmin / Admin@12345` (override with `APP_ADMIN_USERNAME`, `APP_ADMIN_EMAIL`, `APP_ADMIN_PASSWORD`, `APP_ADMIN_NAME`).
- Change the password immediately after first login (Profile → Change Password).

## 6. REST API overview

All endpoints are JSON, authenticated by session cookie (form login), CSRF-protected for state-changing requests (obtain the token from the `_csrf` meta tags; the shared `App.api()` helper in `static/js/app.js` adds it automatically). Errors always use the `ErrorResponse` shape.

| Area | Endpoints |
|---|---|
| Dashboard | `GET /api/dashboard/overview`, `GET /api/dashboard/kpis` |
| Users | `GET/POST /api/users`, `GET/PUT /api/users/{id}`, `POST /api/users/{id}/toggle`, `POST /api/users/{id}/reset-password`, `POST /api/users/change-password` |
| Roles | `GET /api/roles`, `GET /api/roles/permissions`, `GET/PUT /api/roles/{id}/permissions` |
| Settings | `GET/PUT /api/settings/company`, `POST /api/settings/logo`, `GET /api/settings/audit`, `GET /api/settings/authorities[/options]`, `POST/PUT /api/settings/authorities[/{id}]`, `POST /api/settings/authorities/{id}/signature|toggle` |
| Parties | `GET/POST /api/parties`, `GET/PUT /api/parties/{id}`, `POST /api/parties/{id}/toggle`, `GET /api/parties/options`, `GET /api/parties/{id}/ledger` |
| Suppliers | `GET/POST /api/suppliers`, `GET/PUT /api/suppliers/{id}`, `POST /api/suppliers/{id}/toggle`, `GET /api/suppliers/options` |
| Products | `GET/POST /api/products`, `GET/PUT /api/products/{id}`, `POST /api/products/{id}/toggle`, `GET /api/products/options|categories|low-stock|stock-movements`, `POST /api/products/stock-adjustments` |
| Parcels | `GET/POST /api/parcels`, `GET/PUT /api/parcels/{id}`, `POST /api/parcels/{id}/toggle`, `GET/POST /api/parcels/returns`, `GET/PUT /api/parcels/returns/{id}`, `POST /api/parcels/returns/{id}/toggle` |
| Quotations | `GET/POST /api/quotations`, `GET/PUT/DELETE /api/quotations/{id}`, `POST /api/quotations/{id}/status` |
| Work orders | `GET/POST /api/work-orders` (multipart), `GET/PUT /api/work-orders/{id}`, `POST /api/work-orders/{id}/file|status|delete`, `GET /api/work-orders/open?partyId=` |
| Bills | `GET/POST /api/bills` (multipart `data` + optional `file`), `GET/PUT /api/bills/{id}`, `POST /api/bills/{id}/lock|unlock|cancel`, `GET /api/bills/challans`, `GET/PUT /api/bills/challans/{id}` |
| Money receipts | `GET/POST /api/money-receipts`, `GET/PUT /api/money-receipts/{id}`, `POST /api/money-receipts/{id}/lock|unlock|cancel`, `GET /api/money-receipts/due-bills?partyId=` |
| Sales returns | `GET/POST /api/sales-returns`, `GET /api/sales-returns/{id}`, `POST /api/sales-returns/{id}/cancel` |
| Reports | `GET /api/reports/sales|vat|pending|stock|profit|party-ledger/{partyId}` (query: `from`, `to`, `partyId`, `vatStatus`) |

### API conventions
- Pagination responses: `{content, page, size, totalElements, totalPages, hasNext, hasPrevious}`.
- Multipart document creation: part `data` = JSON body (Content-Type `application/json`), part `file` = uploaded file.
- Dates are ISO `yyyy-MM-dd`; timestamps are ISO-8601.

## 7. Pages (Thymeleaf)
| Route | Purpose |
|---|---|
| `/login` | Sign in (username or email) |
| `/dashboard` | Interactive dashboard |
| `/parties`, `/parties/{id}` | Parties list / statement & ledger |
| `/suppliers` | Suppliers |
| `/products` | Products, stock adjustments, movements |
| `/parcels`, `/parcel-returns` | Parcel registers |
| `/quotations`, `/quotations/new`, `/quotations/{id}/edit`, `/quotations/{id}` | Quotations CRUD + print |
| `/work-orders` | Work order register |
| `/bills`, `/bills/new`, `/bills/{id}/edit`, `/bills/{id}` | Bills (unified bill + work order page) + print |
| `/challans`, `/challans/{id}` | Challan register + print |
| `/money-receipts`, `/money-receipts/new`, `/money-receipts/{id}/edit`, `/money-receipts/{id}` | Money receipts + allocation + print |
| `/sales-returns` | Sales returns |
| `/reports` | Reports with CSV export |
| `/settings`, `/settings/authorities`, `/settings/audit` | Company settings, authorizers, audit trail |
| `/users`, `/roles`, `/profile` | User & role administration, own profile/password |

## 8. Database migrations
- `src/main/resources/db/migration/V1__init_schema.sql` — full schema (MySQL syntax, H2 `MODE=MySQL` compatible).
- `src/main/resources/db/migration/V2__seed_reference_data.sql` — roles + 17 permissions + role-permission mapping.
- **Never modify an applied migration**; always add `V3__...sql` etc.

## 9. Tests
- `tools/test.sh` runs the JUnit 5 suite without Maven (H2 in-memory test profile):
  - `TotalsCalculatorTest` — VAT/AIT/discount math and validation.
  - `SecurityIntegrationTest`, `SecurityRulesIntegrationTest` — auth, permission gating, unlock guard, all pages render.
  - `BillFlowIntegrationTest` — bill + work-order file upload + auto challan + stock deduction, insufficient stock, locking, cancel/restore, VAT+AIT totals, manual amount lines, validation.
  - `MoneyReceiptIntegrationTest` — allocation lifecycle, over-allocation/cross-party guards, lock/cancel reversal.
  - `SalesReturnIntegrationTest` — restock and cancellation.
  - `ReportIntegrationTest` — sales, pending, ledger, stock, profit, VAT status transitions.
  - `ProductIntegrationTest` — duplicate code, stock adjustments, low-stock flag, direct stock edit guard.
- With Maven installed: `mvn test`.

## 10. Repository layout (Java part)
```
pom.xml                          Maven build (Spring Boot parent 3.2.5)
Dockerfile / docker-compose.yml  Container deployment (MySQL + app)
deploy.env.example               Environment template for Docker Compose
src/main/java/com/solverbd/...   Application code
src/main/resources/
  application*.yml               Base / dev / prod / test profiles
  db/migration/                  Flyway migrations
  static/vendor/                 Bootstrap, Bootstrap Icons, Chart.js (local copies)
  static/css/app.css, js/app.js, js/line-editor.js
  templates/                     Thymeleaf templates (layout fragment + pages)
src/test/java/...                Unit + integration tests
tools/dev.sh, tools/test.sh      Maven-less compile/run/test helpers
docs/                            API and database notes
```

## 11. Known conventions / decisions
- **No approval/check flow**: authorizers are selectable on documents and signature images are managed under Settings → Authorizers & Signatures, as requested.
- **Work order + bill on one page**: the bill form includes the work-order file upload; a separate Work Orders page exists for standalone work orders.
- **Manual amounts**: product selection fills the rate from the catalogue, but any rate/amount can be typed manually, and lines without a product are allowed (labour/charges).
- **Unlock permission**: only the seeded Super Admin role holds `bills.unlock`; `RoleService` refuses to grant it to anyone else.
