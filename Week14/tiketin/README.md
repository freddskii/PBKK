# TIKETIN – CodeIgniter 4 + SQL Server LocalDB (Visual Studio)

Online ticket booking per `PRD_Aplikasi_TIKETIN_CodeIgniter4.pdf`. Compact MVC: Controllers → Services → Models, PHP 8.2+, Bootstrap 5.

## 1. Setup (Windows)

**Needs:** PHP 8.2+ with extensions `intl mbstring curl openssl fileinfo gd zip xml dom` **+ `sqlsrv`** (Microsoft Drivers for PHP for SQL Server, matching your PHP version/NTS-TS), Microsoft ODBC Driver 18, Composer, and LocalDB (already installed with Visual Studio).

1. **Database** – Visual Studio → *View → SQL Server Object Explorer* → expand `(localdb)\MSSQLLocalDB` (check with `sqllocaldb info`) → right-clic[text](file://wsl.localhost/Ubuntu/home/freddskii/sem5/PBKK/Week14/home-freddskii-sem5-pbkk-week-snazzy-garden-of-4d7f2caa-353b-4439-abc2-dc65c88980cd.md) [text](file://wsl.localhost/Ubuntu/home/freddskii/sem5/PBKK/Week14/PRD_Aplikasi_TIKETIN_CodeIgniter4.pdf)k it → *New Query* → paste/open `database/tiketin.sql` → *Execute*. It (re)creates `TiketinDB` with all 13 tables and demo data.
2. **Packages** – in this folder: `composer install` (installs CodeIgniter 4, Dompdf, PhpSpreadsheet, endroid/qr-code).
3. **Run** – `php spark serve` → <http://localhost:8080>.
   Connection settings are in `app/Config/Database.php` (Windows authentication, no username/password, no port). Change `tiketin.webhookSecret` in `.env`.
   Tip: keep the project on a Windows path (not `\\wsl$`) – Composer/`spark serve` are much faster there.

## 2. Demo accounts (password `password123`)

| Role | E-mail |
|---|---|
| Super Admin | admin@tiketin.test |
| Organizer | organizer@tiketin.test (owns the 3 seeded events) |
| Ticket Officer | officer@tiketin.test (assigned to the 2 published events) |
| Customer | customer@tiketin.test (or register a new one) |

## 3. Try the full flow (= PRD UAT §12.3)

1. Customer → **Events** → *Tech Seminar 2027* → choose tickets (e.g. VIP × 2 → Rp505.000 incl. Rp5.000 fee) → **Book now** (stock is reserved, 15-min deadline).
2. **Continue to payment** → *Simulate: pay* (sandbox gateway sends a signed callback to the same code path as `POST /webhooks/payment`) → booking **Paid**, e-tickets issued.
3. **My Tickets** → QR code + **PDF** download.
4. Log in as officer → **Check-in** → pick event → scan with the camera or paste the QR token (on **My Tickets**, open *QR token* under a ticket and paste it). Scan again → *rejected, already used*.
5. Admin/Organizer → **Dashboard**, **Reports** (PDF/Excel), **Payments → Verify manually**, **Users**, **Activity log**.
6. Expiry: leave a booking unpaid >15 min (or set `tiketin.paymentMinutes = 1` in `.env`); it becomes **Expired** and stock is released (on page load, or `php spark tiketin:expire` via Task Scheduler).

## 4. Structure

```
app/Config/       Routes.php, Filters.php (CSRF + role filter), Database.php (SQLSRV), Tiketin.php (fee, deadline, secret)
app/Controllers/  Auth, Event (public), Customer, Booking, Payment (+webhook), ETicket, Dashboard,
                  Validation (QR check-in), Report, Admin (users/categories/logs), AdminEvent (events/tickets/officers)
app/Services/     BookingService, PaymentService, TicketService (+QR/PDF/check-in), ReportService
app/Models/       User, Event, EventCategory, TicketCategory, Booking, Payment
app/Filters/      RoleFilter (RBAC)       app/Commands/  tiketin:expire
app/Views/        Bootstrap 5 views       database/tiketin.sql   T-SQL schema + seed
```

## 5. Requirement coverage

| PRD area | Where / how |
|---|---|
| FR-001..007 Auth, RBAC, user admin | `AuthController`, `RoleFilter`, `AdminController` (activate/deactivate in Users). Reset link is shown on screen in development (no SMTP needed). |
| FR-008..017 Events | `AdminEventController` (CRUD, archive = soft delete, poster upload with MIME/ext/size check + random name, publish status), public search/filter in `EventController`. |
| FR-018..025 Tickets | `admin/events/{id}/tickets`: price, quota, max/order, sale period, active/inactive; remaining = quota − reserved − sold; sold-out disables buying. |
| FR-026..035 Booking | `BookingService`: unique code, totals computed server-side, price snapshot in `booking_items`, 15-min deadline, expiry job, history. |
| FR-036..044 Payment | `PaymentService`: multiple attempts, HMAC-SHA256 callback verification, amount/reference match, idempotency (unique index on verified gateway event ids), `payment_logs`. A real gateway (FR-038, *Medium*) is replaced by the sandbox buttons; swap in a provider by posting to `/webhooks/payment` with `X-Signature`. |
| FR-045..051 E-ticket | `TicketService`: one ticket per seat, unique code, 48-char random QR token, QR image, PDF (Dompdf), optional e-mail (runs only if SMTP is set in `.env`). |
| FR-052..060 Check-in | `ValidationController` + `TicketService::checkin`: authenticity, paid, not used, event match, officer assignment; atomic `UPDATE … WHERE status='Valid'`; unique index on `check_ins.e_ticket_id`; recap per event. |
| FR-061..068 Reports | `ReportService`: 7 reports as PDF + Excel with date/event filters; dashboard with Chart.js. |
| NFR | Passwords hashed (`password_hash`), CSRF on all forms (webhook exempt, signed instead), server-side validation, query binding + `esc()` output, DB transactions, audit `activity_logs`, responsive Bootstrap, MVC. Set `app.forceGlobalSecureRequests = true` in production for HTTPS (NFR-003). Backups (NFR-014) are an ops task. |
| Anti-overselling | Reservation = `UPDATE … WHERE quota − reserved − sold >= qty` (atomic) + DB `CHECK (reserved + sold <= quota)`. |

## 6. Deliberate simplifications

* HTML forms use `POST` for update/archive (instead of `PUT`/`DELETE` from the PRD route list).
* Admin fee (Rp5.000), payment deadline (15 min) and webhook secret live in `app/Config/Tiketin.php` / `.env`; no settings screen. No approval step before publishing (PRD: optional) and no automatic refund (PRD: future).
* Plain `.sql` script instead of CI4 migrations, because you asked to use Visual Studio's SQL.

> Note: this code was written without being able to execute PHP in the authoring environment, so run through the flow in §3 once and report any error you hit.
