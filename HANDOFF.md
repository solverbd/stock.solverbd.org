# Handoff — Solver Bill & Challan (Spring Boot 3.2.5 / Java 17)

> **This repository IS the Spring Boot project.** Its root contains `pom.xml`, `src/`,
> `Dockerfile`, `docker-compose.yml`, `docs/`, `README-JAVA.md` and this file.
> Paste this file (or ask the agent to read `HANDOFF.md` at the repo root) in the new chat
> that is connected to this repository. It explains the current state, the conventions,
> and the remaining backlog.

---

## 0. Context — where things live

| What | Where |
|---|---|
| **This repo (Spring Boot app)** | Standalone GitHub repo connected to the new chat. Root = project root (`pom.xml`, `src/`, `Dockerfile`, `docker-compose.yml`, `deploy.env.example`, `README-JAVA.md`, `docs/API.md`, `tools/`, `HANDOFF.md`). |
| **Legacy Laravel app (reference only)** | Old repo `solverbd/stock.solverbd.org` (private). The original Laravel code is at its root; the initial Spring Boot import is PR #1 (`arena/3ef0802a-stock-solverbd-org` branch) of that repo. **Read-only reference** for business rules — do **not** copy Laravel files into this repo and do **not** modify that repo unless the user asks. |

**State at handoff:** the entire Spring Boot project (109 main Java files, 10 test files / 38 JUnit tests, 31 Thymeleaf templates, Flyway V1+V2, vendored Bootstrap/Icons/Chart.js, Docker files, docs, offline `tools/` scripts) has been committed here. Everything below was built in an **offline sandbox** (no Maven, no internet); compilation/tests were done with ECJ + a hand-assembled jar set (`tools/test.sh` → 38/38 green). The Maven build itself (`mvn -B verify`, `mvn package`, `docker compose up`) has **not** yet been executed on a machine with Maven + internet + MySQL — that is the first P0 task.

**Git workflow in the new chat:** work on the session branch you are given, open PRs into `main`, keep `main` releasable. Never force-push `main`.

---

## 1. What the project is

A **Spring Boot 3.2.5 / Java 17 / Spring Data JPA / Spring Security 6 / Flyway / MySQL 8 / Thymeleaf + Bootstrap 5** application for the "Solver Bill & Challan" business: bills, delivery challans, work orders, quotations, money receipts, parties (factories/clients), suppliers, products & stock, parcels, sales returns, reports, dashboard.

- Base package: `com.solverbd.billchallan`
- Build: Maven (`pom.xml`), single executable jar. `mvn test`, `mvn spring-boot:run`.
- Container: `Dockerfile` (multi-stage Maven → Temurin 17 JRE, non-root uid 1001) + `docker-compose.yml` (MySQL 8 healthcheck + app, named volumes `mysql_data`, `uploads_data`).
- Profiles: `dev` (default; H2 file DB `./data/billchallan`, uploads `./uploads`), `prod` (`DB_HOST/DB_PORT/DB_NAME/DB_USER/DB_PASSWORD`, `ddl-auto=validate`, Flyway owns schema), `test` (H2 in-memory).
- Default login on first start: `superadmin` / `Admin@12345` (override with `APP_ADMIN_*` env vars; created by `config/DataInitializer` when the `users` table is empty). Change immediately in production.
- Env template for Docker/Java: **`deploy.env.example`** → copy to `.env`.
- All vendor assets are **local** under `src/main/resources/static/vendor/` (Bootstrap 5.3.3, Bootstrap Icons 1.11.3, Chart.js 4.4.1) — **no CDN; keep it offline-capable**.

### Repository layout

```
pom.xml, Dockerfile, docker-compose.yml, .dockerignore, deploy.env.example, .gitignore
README-JAVA.md            full docs: stack, architecture, 26 features, API table, pages, tests, conventions
docs/API.md               payload examples, error codes, report params, numbering
HANDOFF.md                this file
src/main/java/com/solverbd/billchallan/
  application/    BillChallanApplication
  common/         BaseEntity, exceptions (ApiExceptionHandler, ErrorResponse, BusinessException…), dto/PageResponse,
                  util (SequenceService, Money, TotalsCalculator), service/FileStorageService, audit (AuditService…)
  config/         DataInitializer (Super Admin bootstrap), JpaAuditingConfig, WebConfig (serves /uploads/**)
  security/       SecurityConfig, AppUserPrincipal, AppUserDetailsService, CurrentUser
  identity/       User, Role, Permission + services/DTOs
  settings/       AppSetting, SignatureAuthority (authorizers + signatures)
  party/          Party (FACTORY / CLIENT), ledger
  supplier/       Supplier
  product/        Product, StockMovement (IN / OUT / SET adjustments)
  parcel/         Parcel, ParcelReturn
  quotation/      Quotation, QuotationItem
  sales/          WorkOrder, Bill, BillItem, Challan, ChallanItem
  finance/        MoneyReceipt, MoneyReceiptAllocation
  salesreturn/    SalesReturn, SalesReturnItem
  report/         ReportService (sales, VAT/AIT, pending dues, party ledger, stock, profit)
  dashboard/      DashboardService (KPIs, 12-month / 30-day trend, status doughnut, top parties, low stock)
  web/            16 controllers: *ApiController (REST /api/**) + ViewControllers (Thymeleaf pages)
src/main/resources/
  application*.yml
  db/migration/V1__init_schema.sql   (25 tables), V2__seed_reference_data.sql (3 roles + 17 permissions)
  static/css/app.css, static/js/app.js, static/js/line-editor.js, static/vendor/**
  templates/          31 Thymeleaf files (layout + pages + 4 print sheets)
src/test/java/com/solverbd/billchallan/   10 files, 38 JUnit tests, all passing
src/test/resources/application-test.yml   H2 in-memory, upload-dir build/test-uploads
tools/            dev.sh, test.sh (Maven-less ECJ+JRE runner from the offline sandbox), gen_entities.py, serve_zip.py
```

### Domain model (25 tables, `V1__init_schema.sql`)

`roles permissions role_permissions users app_settings signature_authorities parties suppliers products stock_movements quotations quotation_items bills bill_items work_orders challans challan_items money_receipts money_receipt_allocations parcels parcel_returns sales_returns sales_return_items number_sequences audit_events`

### Security & permissions (17)

`dashboard.view, settings.manage, users.manage, roles.manage, parties.manage, suppliers.manage, products.manage, parcels.manage, quotations.manage, work_orders.manage, bills.manage, bills.unlock, money_receipts.manage, sales_returns.manage, parcel_returns.manage, authorizations.manage, reports.view`

- Roles seeded: 1 = `SUPER_ADMIN` (all), 2 = `ADMIN` (all except `bills.unlock`), 3 = `OPERATOR` (billing subset).
- `bills.unlock` is held only by Super Admin; `RoleService` refuses to grant it to any other role, and the UI guards it.
- Security: session form login (`/login`, username **or** email), logout `/logout`, BCrypt, CSRF enabled for page requests (token in `<meta name="_csrf">`, added by `App.api()`), `/api/**` JSON 401/403 (`UNAUTHORIZED` / `ACCESS_DENIED`).
- Public paths: `/css/** /js/** /images/** /favicon.ico /webjars/** /login /error`; `/uploads/**` requires authentication. Everything else authenticated.
- Method-level `@PreAuthorize("hasAuthority('...')")` on every REST method + `sec:authorize` on menu/buttons.

### Key domain rules

- Numbering `PREFIX-YYYY-NNNN` via `number_sequences`: `BILL, WO, CHN, QTN, MR, SR, PCL, PRTN, ADJ`.
- Money/VAT in `common/util/TotalsCalculator`:
  `subtotal = Σ qty×unitPrice`, `netBase = subtotal − discount`, VAT types `NONE | VAT_ON_TOTAL | VAT_ON_PRODUCT | AIT | VAT_AIT`,
  `totalAmount = netBase + VAT − AIT`. Manual amounts allowed; product per line is **optional** (labour/charges).
- **Bill flow** (`BillService`): creating a bill with an uploaded work-order file auto-creates the Work Order; auto-creates a **Challan** with the same items; deducts product stock (`SALE` movements); insufficient stock → `INSUFFICIENT_STOCK`. Updating reverses and re-applies stock and replaces challan items. Locked bills → `BILL_LOCKED` (unlock needs `bills.unlock`). Cancel restores stock and cancels the challan. Linked work order flips `OPEN → COMPLETED`.
- **Money receipt**: allocations to due bills of the same party; blocks over-allocation and cross-party; unallocated amount = advance; lock/unlock/cancel (cancel reverses allocations).
- **Sales return**: restocks items; cancel re-deducts.
- **Challan** has no form of its own — it is generated by the bill (register + print page only).
- **Quotation** is independent; a bill can reference a quotation of the same party (`quotationId`); no automatic "quotation → bill" conversion button yet.
- **Money receipt authorization** = free-text `authorizedById` from the Authorizers directory; **no approval/check workflow** (explicit requirement).
- **Work orders** are standalone register entries with file upload (PDF/PNG/JPG/DOC/DOCX/XLS/XLSX ≤ 10 MB); also created automatically from the bill page.
- **Print sheets**: bill, challan, money receipt, quotation (4 — HTML + `window.print()` + `@media print` CSS). Work order has **no print/PDF**.
- **CSV export** is client-side in `templates/report/reports.html` (`exportCsv()`, UTF-8 BOM) — the reports API returns JSON only.
- **Error contract** (`ApiExceptionHandler`): `{timestamp, status, code, message, fieldErrors[], path}`; codes `VALIDATION_FAILED, BUSINESS_RULE_VIOLATION, INSUFFICIENT_STOCK, BILL_LOCKED, RECEIPT_LOCKED, NOT_FOUND, ACCESS_DENIED, FILE_TOO_LARGE`.
- **Pagination**: `PageResponse{content, page, size, totalElements, totalPages, hasNext, hasPrevious}`.
- **Multi-part create/update** (bills, work orders): part `data` = JSON (`Content-Type: application/json`), part `file` = upload.
- **Audit**: `audit_events` table + `/settings/audit`; `AuditService.record()` is called for bills (create/update/lock/unlock/cancel), money receipts (create/update/lock/unlock/cancel), sales returns (create/cancel). It is **not** called for parties/suppliers/products/parcels/quotations/work orders/users/settings (`ProductService` injects it but never calls it — harmless, ready for stock-adjustment auditing).
- Dates ISO `yyyy-MM-dd`; timestamps ISO-8601; JSON omits nulls.
- `common/util/Money` = BigDecimal helper (scale 2, HALF_UP, `nz`, `scale`); never use doubles for money.
- `SequenceService.nextNumber(prefix)` is transactional and year-scoped; do not bypass it.
- `@Transactional(readOnly = true)` service methods build all response DTOs (controllers never map entities → avoids `LazyInitializationException`; `open-in-view: false`).
- `App.api(url, {method, body})` in `static/js/app.js` sends the CSRF token; on error it attaches `.fieldErrors`. Helpers: `escapeHtml, formatMoney, formatNumber, formatDate, todayIso, statusPill, toast, confirmDialog, serializeForm, showFieldErrors, qs, debounce, renderPagination`.

### Verification snapshot (at handoff)

- `tools/test.sh` → `Tests found: 38, succeeded: 38, failed: 0, skipped: 0`.
  Cover: totals/money math; security (login, page rendering, permission gating, unlock guard); bill flow (WO upload → WO + auto CHN, stock 50→30, insufficient stock, lock/unlock, cancel restores stock, VAT+AIT totals 2000/100/95/38/1957, manual amount 2501.00, empty items rejected, bill linked to existing WO); money receipts; sales returns; reports (sales/pending/ledger/stock/profit/VAT 0→1); products (duplicate code, IN/OUT/ADJUST, low stock, direct stock edit rejected).
- Dev-server smoke tests were done in the original offline sandbox (port 18080, all pages 200 after login, static vendor 200).
- `tools/dev.sh compile|run|restart|stop` is the sandbox helper (port 18080); on a normal machine use Maven.

---

## 2. What is DONE

1. ✅ Foundation: pom, profiles (base/dev/prod/test), Flyway V1 schema (25 tables) + V2 seed, `BaseEntity` auditing, `DataInitializer`, `FileStorageService`, `WebConfig` `/uploads/**`.
2. ✅ Security: form login by username/email, BCrypt, CSRF, JSON 401/403 for `/api/**`, session principal (`AppUserPrincipal`), `CurrentUser`, `@EnableMethodSecurity`.
3. ✅ Identity: users CRUD, activate/deactivate, reset password (temp `Tmp@xxxxxx`), change own password, roles + permission matrix (grant guard for `bills.unlock`, SUPER_ADMIN role assignment guard).
4. ✅ Settings: company profile + logo upload, VAT/AIT defaults, bank details, T&C, invoice footer; signature authorities directory with signature upload + toggle; audit log view.
5. ✅ Parties (factory/client) CRUD, opening balance, options endpoint, statement/ledger page. Suppliers CRUD.
6. ✅ Products: categories, sale/purchase price, opening stock, reorder level, stock adjustments (IN/OUT/SET + `ADJ` numbering), stock movement history, low-stock endpoint, toggle.
7. ✅ Parcels + Parcel returns registers with statuses and toggles.
8. ✅ Quotations: line editor, VAT/AIT, statuses (DRAFT/SENT/ACCEPTED/REJECTED/EXPIRED), print sheet.
9. ✅ Work orders: standalone register + multipart file upload; created automatically from the bill page.
10. ✅ Bills: list/filter, unified bill + work-order page (new/edit), manual amount lines, optional product per line, auto challan, stock deduction/restore, lock/unlock (`bills.unlock`), cancel, VAT/AIT, print sheet, link to quotation / existing work order.
11. ✅ Challans: register + print sheet (read-only generated documents).
12. ✅ Money receipts: CRUD, due-bills lookup, allocation (partial → PARTIAL / full → PAID), over-allocation and cross-party guards, lock/unlock/cancel, print sheet.
13. ✅ Sales returns: list, create from bill, restock, cancel, audit.
14. ✅ Reports: sales, VAT/AIT (pending vs settled; settled = status PAID/dueAmount 0), pending dues, party ledger, stock valuation, profit (revenue − COGS from stock movements); JSON API + client-side CSV.
15. ✅ Dashboard: KPI cards, 12-month / 30-day trend chart, status doughnut, top parties, recent activity, low-stock alerts.
16. ✅ 31 Thymeleaf templates with shared layout, permission-driven nav, `App` JS helper, `line-editor.js`.
17. ✅ Audit trail for bill / money-receipt / sales-return lifecycle (+ view page).
18. ✅ Tests: 38 JUnit tests (10 files), all green (offline ECJ run).
19. ✅ Docker: multi-stage Dockerfile, docker-compose (MySQL 8 + app), `.dockerignore`, `deploy.env.example`, README `Option A/B/C`, prod notes.
20. ✅ Docs: `README-JAVA.md` (stack, architecture, 26-item feature list, API table, pages, migrations, tests, conventions), `docs/API.md`.

---

## 3. What is LEFT / NEXT (prioritised backlog)

### P0 — verify & make it CI-ready (start here)
- [ ] **Run the Maven build for the first time** on a machine with Maven + internet:
  `mvn -B verify` (must pass all 38 tests on the `test` profile), `mvn -B package`, then `docker compose up -d --build` against real MySQL 8: check Flyway V1/V2 apply cleanly, Super Admin is bootstrapped, login works, create a bill with a work-order PDF, print bill/challan, create a money receipt, check reports/dashboard. Fix anything that only shows up under real Maven/MySQL (e.g. H2-vs-MySQL SQL differences in `ReportService` `jdbc.query(...)` SQL — it uses native queries with MySQL syntax).
- [ ] **Add a GitHub Actions CI workflow** (`.github/workflows/ci.yml`): `actions/checkout@v4`, `actions/setup-java@v4` (temurin 17, maven cache), `mvn -B verify` with the `test` profile. There are no checks on the repo today.
- [ ] **Production hardening**: `.env` from `deploy.env.example` with strong `APP_ADMIN_PASSWORD`, DB passwords; `SPRING_PROFILES_ACTIVE=prod`; restart policy `unless-stopped`; a `docker-compose.prod.yml` or Caddy/Nginx TLS reverse proxy if it goes public; `mysqldump` backup cron; rotate credentials after first deploy; change `superadmin` password on first login.
- [ ] **Confirm the `tools/` folder** is only a sandbox convenience (its scripts hard-code `/home/user/tools/...` paths). Either keep with a README note or delete; they are not needed with Maven. `tools/serve_zip.py` and `gen_entities.py` are definitely disposable.

### P1 — known gaps / functional follow-ups
- [ ] **Party ledger excludes sales-return credits** — `ReportService.partyLedger` sums bills (debit) and money receipts (credit) only; sales returns are not netted (verified in the smoke test: debit 5616, credit 2500, closing 3116, `SR-2026-0001` missing). Decide with the user and, if wanted, add sales returns as credits (also to the opening balance for dates before `from`).
- [ ] **Work order print sheet** — no printable work order (only bill/challan/receipt/quotation have print views).
- [ ] **Quotation → Bill shortcut** — a bill can *select* a quotation of the same party, but there is no "create bill from quotation" button/prefill (copy items + set `quotationId`, optionally mark the quotation `ACCEPTED`).
- [ ] **Server-side PDF export** — the 4 print sheets rely on browser `window.print()`. Add OpenPDF/iText/Flying Saucer only if the user asks.
- [ ] **Server-side CSV export** (`GET /api/reports/{type}/export.csv`) if downloads should work without JS.
- [ ] **Audit coverage** — extend `AuditService.record()` to parties, suppliers, products (stock adjustments), parcels, quotations, work orders, users, settings, if full audit is required.
- [ ] **Test coverage gaps** — no dedicated integration tests for parcels, quotations, work orders (standalone), users/roles/settings APIs, dashboard. Current suite covers bills, money receipts, sales returns, reports, products, security.
- [ ] **Force password change** — a reset user gets `mustChangePassword = true` (exposed on the principal), but Spring Security 6's default `DaoAuthenticationProvider` no longer rejects `isCredentialsNonExpired() == false` and no page enforces a change. If required, add a filter/success-handler redirect to `/profile`.

### P2 — nice to have
- [ ] **Legacy Laravel data import** (from the old `solverbd/stock.solverbd.org` database): factories → parties `FACTORY`, clients → `CLIENT`, old bills → bills (types `GENERAL/REPAIR/SERVICE/OTHER`), opening stock, suppliers. Not started; do it as a one-off importer (Spring `CommandLineRunner` under a `--import` profile or a script), not as Flyway data migration unless the user prefers.
- [ ] `old_bills` parity/mapping from the legacy table.
- [ ] Pagination for monthly/annual reports (sales/VAT return full lists).
- [ ] Excel/XLSX export for reports.
- [ ] Backup/restore docs for the compose setup.

---

## 4. Rules & conventions (must keep in the new chat)

1. **This repo = Spring Boot app only.** Do not copy Laravel code or Laravel `.env.example` in. Legacy behaviour, if needed, is read from the old repo `solverbd/stock.solverbd.org` (reference only, do not modify it unless the user says so).
2. **Offline-first UI**: no CDN links; Bootstrap/Icons/Chart.js stay vendored under `static/vendor`. New assets must be added locally there.
3. **Flyway owns the schema** in `prod` (`ddl-auto: validate`). Never edit an applied migration; add `V3__*.sql` etc. Keep SQL H2-compatible (`MODE=MySQL`) for the `dev`/`test` profiles.
4. **Entities never leave services**: controllers return DTO records; all response mapping inside `@Transactional(readOnly = true)` service methods.
5. **New REST endpoint** = `@PreAuthorize("hasAuthority('<perm>')")` + Bean Validation on the request record + domain guard in the service + `sec:authorize` for menu/button + a line in `README-JAVA.md §6` / `docs/API.md` if the contract is non-obvious.
6. **Money** via `common/util/Money` (BigDecimal, scale 2, HALF_UP); **totals** only via `TotalsCalculator`; **document numbers** only via `SequenceService`.
7. **Error codes** as in §1 (`ApiExceptionHandler` + `BusinessException("CODE", "message")`); no ad-hoc 500s for domain errors.
8. **Add JUnit tests for every new rule** (JUnit 5 + MockMvc; base class `common/IntegrationTest` with `superAdmin()` / `csrf()` helpers; `src/test/resources/application-test.yml`). Keep the suite green (38/38 baseline). Run `mvn test` (or `tools/test.sh` if truly no Maven).
9. **Keep `README-JAVA.md` and `docs/API.md` in sync** with every feature/API change.
10. **Git hygiene**: never commit `out/`, `out-test/`, `target/`, `data/`, `uploads/`, `boot.log`, `.env`, `*.zip`. Do all work on the current session branch and open PRs into `main`; never force-push `main`.
11. Default dev credentials `superadmin / Admin@12345` are for local/dev only; never hardcode production secrets.

---

## 5. Quick commands

```bash
# with Maven (recommended)
mvn -B verify                      # compile + 38 tests (H2 test profile)
mvn -B package -DskipTests         # build the bootable jar into target/
mvn spring-boot:run                # dev profile: H2 file DB ./data, uploads ./uploads, port 8080

# with Docker (MySQL 8)
cp deploy.env.example .env         # edit passwords first
docker compose up -d --build
docker compose logs -f app

# offline sandbox helpers (no Maven; ECJ + JRE, paths hard-coded to the old sandbox)
tools/dev.sh compile | run | restart | stop    # port 18080, H2 file DB, boot.log
tools/test.sh                                  # 38 tests, H2 in-memory
```

Useful URLs after boot: `/login` → `/dashboard`, `/bills`, `/bills/new`, `/challans`, `/money-receipts`, `/sales-returns`, `/quotations`, `/work-orders`, `/reports`, `/settings`, `/users`, `/roles`, `/profile`. API docs: `README-JAVA.md §6` and `docs/API.md`.

---

## 6. First message for the new chat (copy-paste)

> This repository is the **Solver Bill & Challan** app — a **Spring Boot 3.2.5 / Java 17** project (legacy Laravel reference lives in the separate old repo `solverbd/stock.solverbd.org`, do not modify it).
>
> Please read `HANDOFF.md` at the repo root first — it lists what is already implemented, the conventions to keep, and the remaining backlog. Then start:
> 1. Run `mvn -B verify` and confirm the 38 tests pass; fix anything that fails under real Maven.
> 2. Add a GitHub Actions CI workflow (`.github/workflows/ci.yml`, JDK 17 temurin, `mvn -B verify`).
> 3. Review the `prod` profile + `docker-compose.yml` startup against a real MySQL 8 and report anything broken.
> After that we will pick from the P1 list (party ledger sales-return credits, work-order print, quotation→bill shortcut, audit coverage, more tests).
>
> Constraints: keep the app fully offline-capable (no CDN), never edit an applied Flyway migration (add `V3__*.sql`), keep `README-JAVA.md` / `docs/API.md` updated, add JUnit tests for new rules, and work only on the current session branch with PRs into `main`.
