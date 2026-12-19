# Handoff — Bill & Challan (Spring Boot 3.2.5 / Java 17)

> Paste this file (or its content) into a new chat that has access to the GitHub repo
> `solverbd/stock.solverbd.org` (private). It tells the new session exactly where the
> project stands, what is done, what is left, and the rules to follow.

---

## 0. How to start the new chat

**Repository:** `https://github.com/solverbd/stock.solverbd.org` (private, owner `solverbd`).

**Branch / PR state at handoff**
- `main` = commit `dbd3c0f` — untouched legacy Laravel app + original files.
- PR **#1** is OPEN: `arena/3ef0802a-stock-solverbd-org` → `main`, 2 commits:
  - `af2e593` — the whole Spring Boot project (178 files, +15,784 lines).
  - `c7e8036` — adds `solver-bill-challan-springboot.zip` (downloadable archive, 263 entries, ~690 KB) to the branch.
- PR URL: https://github.com/solverbd/stock.solverbd.org/pull/1
- **Recommended first step in the new chat:** merge PR #1 into `main` (or create a fresh branch from `main` after merge and work there). Drop commit `c7e8036` (the zip) before merging if you do not want the archive inside `main`:
  ```bash
  git checkout main && git pull
  # either merge as-is, or first remove the zip commit on the PR branch:
  # git checkout arena/3ef0802a-stock-solverbd-org && git rm solver-bill-challan-springboot.zip && git commit -m "Drop zip artifact" && git push
  gh pr merge 1 --merge
  ```
- **Never** switch to / push to branches other than the one the chat session is on. Work on `main` (or a session branch), not on `arena/3ef0802a-stock-solverbd-org` unless that is the session branch.

**What NOT to touch**
- The legacy Laravel tree at repo root (`app/`, `config/`, `database/`, `routes/`, `resources/`, `composer.json`, `.env.example`, …) — it is the reference implementation and must stay untouched.
- `.env.example` is the Laravel template. The Java/Docker env template is **`deploy.env.example`** (copy to `.env`).

---

## 1. What the project is

A ground-up **Spring Boot 3.2.5 / Java 17 / Spring Data JPA / Spring Security 6 / Flyway / MySQL 8 / Thymeleaf + Bootstrap 5** rewrite of the legacy Laravel "Solver Bill & Challan" (bill, challan, money receipt, quotation, parcel, sales-return, stock, reports) app.

- Base package: `com.solverbd.billchallan`
- Build: Maven (`pom.xml`), single executable jar. `mvn test`, `mvn spring-boot:run`.
- Container: `Dockerfile` (multi-stage Maven → Temurin 17 JRE, non-root uid 1001) + `docker-compose.yml` (MySQL 8 healthcheck + app, named volumes `mysql_data`, `uploads_data`).
- Profiles: `dev` (default; H2 file DB `./data/billchallan`, uploads `./uploads`), `prod` (`DB_HOST/DB_PORT/DB_NAME/DB_USER/DB_PASSWORD`, `ddl-auto=validate`, Flyway owns schema), `test` (H2 in-memory).
- Default login on first start: `superadmin` / `Admin@12345` (override with `APP_ADMIN_*` env vars; created by `config/DataInitializer` when `users` table is empty).
- All vendor assets are **local** under `src/main/resources/static/vendor/` (Bootstrap 5.3.3, Bootstrap Icons 1.11.3, Chart.js 4.4.1) — **no CDN, must stay offline-capable**.

### Layout (Java part)

```
pom.xml, Dockerfile, docker-compose.yml, .dockerignore, deploy.env.example
README-JAVA.md            full docs: stack, architecture, 26 features, API table, pages, tests, conventions
docs/API.md               payload examples, error codes, report params, numbering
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
tools/            dev.sh, test.sh (Maven-less ECJ+JRE runner used in the original sandbox), gen_entities.py, serve_zip.py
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

### Key domain rules (carried over from Laravel)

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
- **CSV export** is client-side in `templates/report/reports.html` (`exportCsv()`, UTF-8 BOM) — reports API returns JSON only.
- **Error contract** (`ApiExceptionHandler`): `{timestamp, status, code, message, fieldErrors[], path}`; codes `VALIDATION_FAILED, BUSINESS_RULE_VIOLATION, INSUFFICIENT_STOCK, BILL_LOCKED, RECEIPT_LOCKED, NOT_FOUND, ACCESS_DENIED, FILE_TOO_LARGE`.
- **Pagination**: `PageResponse{content, page, size, totalElements, totalPages, hasNext, hasPrevious}`.
- **Multi-part create/update** (bills, work orders): part `data` = JSON (`Content-Type: application/json`), part `file` = upload.
- **Audit**: `audit_events` table + `/settings/audit`; `AuditService.record()` is called for bills (create/update/lock/unlock/cancel), money receipts (create/update/lock/unlock/cancel), sales returns (create/cancel). It is **not** called for parties/suppliers/products/parcels/quotations/work orders/users/settings (only `ProductService` injects it but never calls it). `ProductService` has an unused `auditService` field — harmless, can be used for stock adjustments.
- Dates ISO `yyyy-MM-dd`; timestamps ISO-8601; JSON omits nulls.
- `common/util/Money` = BigDecimal helper (scale 2, HALF_UP, `nz`, `scale`); do not use doubles for money.
- `SequenceService.nextNumber(prefix)` is transactional and year-scoped; do not bypass it.
- `@Transactional(readOnly = true)` service methods build all response DTOs (controllers never map entities → prevents `LazyInitializationException`, `open-in-view: false`).

### Verification snapshot (at handoff)

- `tools/test.sh` → `Tests found: 38, succeeded: 38, failed: 0, skipped: 0`.
  Cover: totals/money math; security (login, page rendering, permission gating, unlock guard); bill flow (WO upload → WO + auto CHN, stock 50→30, insufficient stock, lock/unlock, cancel restores stock, VAT+AIT totals 2000/100/95/38/1957, manual amount 2501.00, empty items rejected, bill linked to existing WO); money receipts; sales returns; reports (sales/pending/ledger/stock/profit/VAT 0→1); products (duplicate code, IN/OUT/ADJUST, low stock, direct stock edit rejected).
- `tools/dev.sh compile|run|restart|stop` on port 18080 was used in the original sandbox with curl smoke tests (all pages 200 after login, static vendor 200). Not required if Maven is available — use `mvn spring-boot:run`.

---

## 2. What is DONE (checklist)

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
16. ✅ 31 Thymeleaf templates with shared layout, permission-driven nav, `App` JS helper (fetch + CSRF + error field mapping + toasts + confirm dialogs + pagination), `line-editor.js`.
17. ✅ Audit trail for bill / money-receipt / sales-return lifecycle (+ view page).
18. ✅ Tests: 38 JUnit tests (10 files), all green.
19. ✅ Docker: multi-stage Dockerfile, docker-compose (MySQL 8 + app), `.dockerignore`, `deploy.env.example`, README `Option A/B/C`, prod notes.
20. ✅ Docs: `README-JAVA.md` (stack, architecture, 26-item feature list, API table, pages, migrations, tests, conventions), `docs/API.md`.
21. ✅ PR #1 opened; downloadable zip committed on the branch (+ handoff file).

---

## 3. What is LEFT / NEXT (prioritised backlog)

### P0 — before merging / going live
- [ ] **Merge PR #1** into `main` (see §0). Optionally drop the zip commit `c7e8036` first.
- [ ] **Run the Maven build once on a machine with Maven + internet** (`mvn -q verify`): the original sandbox was offline and could only compile with ECJ + a hand-assembled jar set. Verify `mvn test` passes and `mvn package` produces a bootable jar, then `docker compose up -d --build` against MySQL 8 (Flyway on a real MySQL, seed + Super Admin bootstrap, login, create one bill, print).
- [ ] **Add a GitHub Actions CI workflow** (`.github/workflows/ci.yml`): JDK 17 (temurin), `mvn -B verify` with the `test` profile (H2) — there are no checks on the repo today.
- [ ] **Production hardening**: change `APP_ADMIN_PASSWORD`/DB passwords in the server `.env`; set `SPRING_PROFILES_ACTIVE=prod`; restart policy `unless-stopped` — or create a separate `docker-compose.prod.yml` with Caddy/Nginx TLS + backup cron.
- [ ] **Rotate DB credentials** after first deploy; the seeded default `superadmin / Admin@12345` is documented and must be changed on first login.

### P1 — known gaps / functional follow-ups
- [ ] **Party ledger excludes sales-return credits** — `ReportService.partyLedger` sums bills (debit) and money receipts (credit) only; sales returns are not netted (verified by smoke test: debit 5616, credit 2500, closing 3116 with `SR-2026-0001` missing). Decide with the user and, if wanted, add sales returns as credits (also include them in opening balance for dates before `from`).
- [ ] **Work order print sheet** — no printable work order (only bill/challan/receipt/quotation have print views).
- [ ] **Quotation → Bill shortcut** — a bill can *select* a quotation of the same party, but there is no "create bill from quotation" button/prefill (would copy items + set `quotationId` and optionally mark the quotation `ACCEPTED`).
- [ ] **Server-side PDF export** — the 4 print sheets are browser `window.print()`, not generated PDFs. Only do this if requested (would need OpenPDF/iText or Flying Saucer in `pom.xml`).
- [ ] **Audit coverage** — extend `AuditService.record()` to parties, suppliers, products (stock adjustments — `ProductService` already has an unused `auditService` field), parcels, quotations, work orders, users, settings, if full audit is required.
- [ ] **CSV export server-side** (`GET /api/reports/{type}/export.csv`) if downloads should work without JS.
- [ ] **Test coverage** for modules without dedicated integration tests: parcels, quotations, work orders (standalone), users/roles/settings APIs, dashboard. Current suite covers bills, money receipts, sales returns, reports, products, security.
- [ ] **`DataInitializer` reset-password flow** — a user whose password was reset gets `mustChangePassword = true`, and the flag is reported in the principal (`mustChangePassword` / `isCredentialsNonExpired()`), but Spring Security 6's default `DaoAuthenticationProvider` no longer rejects `isCredentialsNonExpired() == false`, and no page forces a change. If "must change on first login" is wanted, enforce it (e.g. a filter / success handler redirecting to `/profile`).

### P2 — nice to have / product polish
- [ ] **Legacy data import** from the Laravel MySQL DB (factories → parties `FACTORY`, clients → `CLIENT`, old bills → bills, opening stock) — not started; would be a standalone `V3__...` + one-off importer (Flyway is the migration tool, but an importer script or a Spring `CommandLineRunner` with `--import` profile is cleaner).
- [ ] **Legacy `old_bills`** parity: bill types `GENERAL/REPAIR/SERVICE/OTHER` exist, but no dedicated import/mapping from the legacy table.
- [ ] **Pagination** on monthly/annual reports (sales/VAT currently return full lists).
- [ ] **Backup/restore** docs + `mysqldump` cron for the compose setup.
- [ ] **Excel export** (XLSX) for reports, if requested.
- [ ] **PWA/offline** not needed — assets are already local; do not add CDNs.

---

## 4. Rules & conventions for the new session (must keep)

1. **Never modify the legacy Laravel tree** (root `app/`, `config/`, `database/`, `routes/`, `resources/`, `composer.json`, `.env.example`). Extract rules from it; don't edit it. Java env template stays `deploy.env.example`.
2. **Offline-first UI**: no CDN links; Bootstrap/Icons/Chart.js are vendored under `static/vendor`. Any new asset must be added locally there.
3. **Flyway owns the schema** in `prod` (`ddl-auto: validate`). Never edit an applied migration; add `V3__*.sql` etc. (H2 `MODE=MySQL` used by dev/tests, so SQL must stay H2-compatible: no MySQL-only DDL edge cases beyond what V1 already uses.)
4. **Entities never leave services**: controllers return DTO records; all response mapping inside `@Transactional(readOnly = true)` service methods.
5. **New REST endpoint** = `@PreAuthorize("hasAuthority('<perm>')")` + DTO validation (`BiValidation` on request records) + domain guard in service + UI `sec:authorize` for the menu/button + a line in `README-JAVA.md §6` / `docs/API.md` if the contract is non-obvious.
6. **Money** via `common/util/Money` (BigDecimal, scale 2, HALF_UP); **totals** only via `TotalsCalculator`; **document numbers** only via `SequenceService`.
7. **Error codes** stay as listed in §1 (`ApiExceptionHandler` + `BusinessException("CODE", "message")`); do not add ad-hoc HTTP 500s for domain errors.
8. **Add tests for every new rule** (JUnit 5 + MockMvc, `common/IntegrationTest` base with `superAdmin()` / CSRF helpers; H2 test profile `src/test/resources/application-test.yml`). Run `tools/test.sh` if Maven is unavailable, or `mvn test` otherwise. Keep the suite green (38/38 baseline).
9. **Keep `README-JAVA.md` and `docs/API.md` in sync** with any feature/API change.
10. **Git hygiene**: never commit `out/`, `out-test/`, `target/`, `data/`, `uploads/`, `boot.log`, `.env`, `*.zip` (the committed zip is a deliberate exception on the PR branch). Do all work on the current session branch; PRs into `main`.
11. Default dev credentials `superadmin / Admin@12345` are for local/dev only; never hardcode production secrets.

---

## 5. Quick commands

```bash
# with Maven (recommended)
mvn -B verify                      # compile + 38 tests (H2 test profile)
mvn -B package -DskipTests         # build bootable jar in target/
mvn spring-boot:run                # dev profile: H2 file DB ./data, uploads ./uploads, port 8080

# with Docker (MySQL 8)
cp deploy.env.example .env         # edit passwords first
docker compose up -d --build
docker compose logs -f app

# offline sandbox helpers (no Maven; ECJ + JRE)
tools/dev.sh compile | run | restart | stop    # port 18080, H2 file DB, boot.log
tools/test.sh                                  # 38 tests, H2 in-memory
```

Useful URLs after boot: `/login` → `/dashboard`, `/bills`, `/bills/new`, `/challans`, `/money-receipts`, `/sales-returns`, `/quotations`, `/work-orders`, `/reports`, `/settings`, `/users`, `/roles`, `/profile`. API docs: `README-JAVA.md §6` and `docs/API.md`.

---

## 6. First message to send in the new chat (copy-paste)

> This repo is the **Bill & Challan** project: legacy Laravel app at the root (reference only, do not modify) plus a new **Spring Boot 3.2.5 / Java 17** rewrite (`pom.xml`, `src/`, `Dockerfile`, `docker-compose.yml`, `docs/`, `README-JAVA.md`, `HANDOFF.md`). PR #1 (`arena/3ef0802a-stock-solverbd-org` → `main`) contains the Java project.
>
> Please read `HANDOFF.md` at the repo root first — it lists everything already implemented, the conventions to keep, and the remaining backlog. Then:
> 1. Merge PR #1 into `main` (or tell me what you plan if you need a decision), and
> 2. Start with the P0 items: add a GitHub Actions CI workflow (JDK 17, `mvn -B verify`) and review the `prod` profile / Docker setup. After that we will pick from the P1 list (party ledger sales-return credits, work-order print, quotation→bill shortcut, audit coverage, more tests).
>
> Constraints: keep the app fully offline-capable (no CDN), never modify the Laravel tree, never edit an applied Flyway migration (add `V3__*.sql`), keep `README-JAVA.md` / `docs/API.md` updated, add JUnit tests for new rules, and work only on the current session branch.
