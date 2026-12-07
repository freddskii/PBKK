# Plan: TIKETIN test list + dependency list (Week14)

## Context
`Week14/` contains only `PRD_Aplikasi_TIKETIN_CodeIgniter4.pdf` (online ticket booking on CodeIgniter 4). No code exists yet.
The user wants (1) a test list in a markdown file that we can both review against the PRD before/while building,
and (2) a list of dependencies to install. DB decision (user's answer): **PHP runs on Windows and connects to
Visual Studio's SQL Server LocalDB** `(localdb)\MSSQLLocalDB` (same DB as Week5/Week6), instead of the PRD's MySQL for now.
The PRD text was extracted already (FR-001..FR-068, NFR-001..015, business rules §11, testing §12, UAT §12.3).

Deliverables: this plan copied to `Week14/PLAN.md` (first step, per user request), then two new files, written in English (PRD terms such as status names kept as-is). No code, no installs.

## File 1 — `Week14/TEST_PLAN.md`

**Header**: purpose, how to use (Status column: `Not run / Pass / Fail / Blocked`, Notes column), test environment
(Windows PHP + LocalDB, `php spark serve`), legend of test levels (Unit / Feature / Integration / UAT / Security / NFR).

**Seed data section** (fixed values so each expected result is concrete):
- Users: admin, organizerA, organizerB, officerA (assigned to Event A), officerB (unassigned), customer1, customer2, inactive user.
- Event A "Tech Seminar 2026" (published, organizerA), Event B (published, organizerB), Event C (draft).
- Ticket categories on Event A: Early Bird Rp100.000 quota 10 (sale period ended); Regular Rp150.000 quota 100 max 5/order;
  VIP Rp250.000 quota 2 max 4/order; one inactive category. Admin fee Rp5.000, payment deadline 15 minutes.

**Test tables**: one table per module, columns `ID | Ref (FR/NFR/Rule) | Scenario | Steps / Input | Expected | Status | Notes`.
1. **Auth (TC-AUTH)**: FR-001..007. Covers register valid/duplicate email/invalid input, password stored hashed,
   login valid → role dashboard, wrong password (generic error), inactive account blocked, logout, reset-password token
   single-use + expiry, session regenerated on login.
2. **RBAC (TC-RBAC)**: §3 matrix. Guest → `/customer/*` redirects to login; customer → `/admin/*` 403; organizer → `/admin/users` 403;
   organizerA edits Event B → 403; customer1 opens customer2's booking or ticket PDF → denied; officerB scans Event A ticket → rejected.
3. **Event (TC-EVT)**: FR-008..017. Covers CRUD, required fields, slug auto and unique, end_time > start_time, poster jpg/png accepted,
   disguised `.php`/oversize rejected, random filename, draft hidden from `/events` and `/events/{slug}` 404,
   archive = soft delete keeps booking history, search and filter.
4. **Ticket (TC-TKT)**: FR-018..025, §8.4. Covers available = quota − reserved − sold, price ≥ 0, quota ≥ 1, sale_start < sale_end,
   quota can't drop below reserved+sold, inactive/outside-period not purchasable, sold out → "habis" + button disabled.
5. **Booking (TC-BKG)**: FR-026..035, §11.1. Covers VIP×2 → subtotal 500.000 + fee 5.000 = **505.000**; qty > max/order, qty > available,
   qty ≤ 0 rejected; unique booking_code; status Pending; expired_at = +15 min; reserved_qty += qty; price snapshot survives later
   price change; tampered client total ignored; expiry job → Expired + stock released; history shows own bookings only.
6. **Payment (TC-PAY)**: FR-036..044, §11.5. Covers pay pending booking only; multiple attempts, single success; callback with valid
   signature → Paid, reserved→sold, tickets issued; invalid signature / amount mismatch / unknown reference rejected with no
   state change; duplicate callback idempotent (no double tickets); callback after expiry; Failed status; every callback in
   payment_logs; webhook exempt from CSRF but not from signature.
7. **E-Ticket (TC-ETK)**: FR-045..051. Covers qty N → N tickets, unique ticket_code, random non-sequential qr_token (≥32 chars), QR holds
   token only, status Valid, PDF download contains all §4.6 fields, issued ≤ 1 min, email (optional).
8. **Check-in (TC-CHK)**: FR-052..060, §11.4. Covers valid → Used + check_ins row (officer, time); rescan rejected with original time;
   unknown token; unpaid/cancelled ticket; wrong event; unassigned officer; attendance recap.
9. **Reporting (TC-RPT)**: FR-061..068. Totals match seed after a scripted set of bookings; revenue counts Paid only; attendance %;
   PDF (`application/pdf`) + Excel (.xlsx) download; organizer sees own events only; date filter; dashboard numbers.
10. **Concurrency (TC-CON)**: VIP has 2 left and two simultaneous bookings of 2 → exactly one succeeds, sold ≤ quota;
    two officers scan the same ticket → one success. Includes how to run it (two `curl` requests in parallel from PowerShell).
11. **Security (TC-SEC)**: §12.4, NFR-002..006, 015. Covers SQLi in search/login, stored XSS in event name/description escaped,
    missing CSRF token → 403, session cookie HttpOnly, upload validation, `.env` not committed, audit log for admin actions, callback replay.
12. **Non-functional (TC-NFR)**: homepage < 3 s, QR validation < 3 s, responsive at 375/768/1280 px, Chrome/Edge/Firefox, MVC structure.
13. **UAT (TC-UAT-01..10)**: the PRD's 10 scenarios (§12.3) verbatim, with expected results.

**Traceability table** at the end: every FR-001..068 and NFR-001..015 → TC IDs, plus "Not covered / out of MVP" notes
(e.g. FR-038 real gateway, so a sandbox or mock is used). This doubles as the completeness check.

**Open questions for review** (items the PRD leaves undecided): approval step before publish (§5.1), refund flow,
admin fee configurable?, max poster size, reset-password channel (email needs SMTP).

## File 2 — `Week14/DEPENDENCIES.md`

Checklist format (`- [ ]`) so the user can tick items off.
1. **Windows tooling**: PHP 8.3 x64 (NTS zip from windows.php.net) on PATH; Composer for Windows; Git; VS Code + PHP Intelephense (optional).
2. **php.ini extensions to enable**: intl, mbstring, curl, openssl, fileinfo, gd, zip, xml/dom/xmlreader/xmlwriter/simplexml, sodium (optional),
   plus `sqlsrv` + `pdo_sqlsrv`. Include a note on which item needs which extension (CI4: intl/mbstring; Dompdf: dom/mbstring/gd;
   PhpSpreadsheet: zip/xml/gd; QR: gd).
3. **SQL Server side**: SQL Server LocalDB (already installed with Visual Studio; verify with `sqllocaldb info`), Microsoft ODBC Driver 18
   for SQL Server, Microsoft Drivers for PHP for SQL Server (DLLs matching PHP 8.3 NTS x64), creating DB `TiketinDB` via SQL Server Object Explorer.
4. **CI4 `.env` example** for SQLSRV: `database.default.DBDriver = SQLSRV`, `hostname = (localdb)\MSSQLLocalDB`, `database = TiketinDB`,
   Windows auth (empty username/password), `encrypt = false`. Verify with `php spark db:table` / `php spark migrate`.
5. **Composer packages**: `codeigniter4/appstarter` (project), `dompdf/dompdf`, `phpoffice/phpspreadsheet`, `endroid/qr-code`; dev:
   `phpunit/phpunit`, `fakerphp/faker` (ship with appstarter).
6. **Frontend (CDN, no install)**: Bootstrap 5.3, Bootstrap Icons, DataTables, Chart.js, `html5-qrcode` (camera scanner for officer page).
7. **External / later**: payment gateway sandbox account (e.g. Midtrans sandbox) or a mock gateway for MVP; SMTP test inbox
   (e.g. Mailtrap) for reset-password/e-ticket email.
8. **LocalDB caveats vs PRD's MySQL** (so moving to MySQL later is only a `.env` change): use CI4 migrations, not raw DDL;
   no ENUM (VARCHAR + validation); JSON payload → text column; SQL Server unique index allows only one NULL, so use filtered unique
   index or NOT NULL for `payment_reference`/`gateway_event_id`; do stock and check-in locking with a conditional `UPDATE ... WHERE
   quota - reserved_qty - sold_qty >= ?` / `WHERE status = 'Valid'` (portable) instead of MySQL `FOR UPDATE`.
9. **WSL note**: the repo lives in WSL (`~/sem5/PBKK/Week14`); Windows PHP can open it via `\\wsl.localhost\...` but Composer and
   `spark serve` are slow there. Recommend creating the CI4 project in a Windows folder (or cloning the repo to Windows) and
   committing from there.
10. **Verify-install commands**: `php -v`, `php -m` (check sqlsrv, intl, gd, zip), `composer -V`, `sqllocaldb info MSSQLLocalDB`.

## Verification
- Cross-check the traceability table: every FR-001..068 and NFR-001..015 from the PRD appears, and all 10 UAT scenarios are present.
- Spot-check expected values against PRD numbers (505.000 total, 15-minute expiry, available formula, statuses Pending/Paid/Expired/Cancelled/Refunded, Valid/Used/Cancelled).
- Render both files with a markdown preview (VS Code) to confirm the tables are well-formed.
- Nothing is executed or installed; no git commit unless the user asks.
