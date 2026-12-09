/* TIKETIN - SQL Server (LocalDB) schema + seed data.
   Run in Visual Studio: SQL Server Object Explorer > (localdb)\MSSQLLocalDB > right-click > New Query > paste > Execute.
   Safe to re-run: it drops and recreates TiketinDB. Demo password for all seed users: password123 */
USE master;
GO
IF DB_ID('TiketinDB') IS NOT NULL
BEGIN
    ALTER DATABASE TiketinDB SET SINGLE_USER WITH ROLLBACK IMMEDIATE;
    DROP DATABASE TiketinDB;
END
GO
CREATE DATABASE TiketinDB;
GO
USE TiketinDB;
GO

CREATE TABLE roles (
    id INT IDENTITY PRIMARY KEY,
    role_name VARCHAR(30) NOT NULL UNIQUE,
    description NVARCHAR(150) NULL
);

CREATE TABLE users (
    id INT IDENTITY PRIMARY KEY,
    role_id INT NOT NULL REFERENCES roles(id),
    name NVARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(30) NULL,
    status VARCHAR(10) NOT NULL DEFAULT 'active',        -- active | inactive
    reset_token VARCHAR(64) NULL,
    reset_expires DATETIME2(0) NULL,
    created_at DATETIME2(0) NULL,
    updated_at DATETIME2(0) NULL
);

CREATE TABLE event_categories (
    id INT IDENTITY PRIMARY KEY,
    category_name NVARCHAR(80) NOT NULL UNIQUE,
    description NVARCHAR(200) NULL
);

CREATE TABLE events (
    id INT IDENTITY PRIMARY KEY,
    organizer_id INT NOT NULL REFERENCES users(id),
    category_id INT NOT NULL REFERENCES event_categories(id),
    event_name NVARCHAR(150) NOT NULL,
    slug VARCHAR(180) NOT NULL UNIQUE,
    description NVARCHAR(MAX) NULL,
    poster VARCHAR(100) NULL,
    event_date DATE NOT NULL,
    start_time TIME(0) NOT NULL,
    end_time TIME(0) NOT NULL,
    venue NVARCHAR(150) NOT NULL,
    address NVARCHAR(255) NOT NULL,
    status VARCHAR(10) NOT NULL DEFAULT 'draft',         -- draft | published | archived (soft delete)
    created_at DATETIME2(0) NULL,
    updated_at DATETIME2(0) NULL
);
CREATE INDEX ix_events_status_date ON events(status, event_date);

CREATE TABLE ticket_categories (
    id INT IDENTITY PRIMARY KEY,
    event_id INT NOT NULL REFERENCES events(id),
    ticket_name NVARCHAR(80) NOT NULL,
    price DECIMAL(12,0) NOT NULL CHECK (price >= 0),
    quota INT NOT NULL CHECK (quota >= 1),
    reserved_qty INT NOT NULL DEFAULT 0,
    sold_qty INT NOT NULL DEFAULT 0,
    max_per_order INT NOT NULL DEFAULT 5 CHECK (max_per_order >= 1),
    sale_start DATETIME2(0) NOT NULL,
    sale_end DATETIME2(0) NOT NULL,
    status VARCHAR(10) NOT NULL DEFAULT 'active',        -- active | inactive
    -- last line of defence against overselling: Available = quota - reserved - sold must stay >= 0
    CONSTRAINT ck_stock CHECK (reserved_qty >= 0 AND sold_qty >= 0 AND reserved_qty + sold_qty <= quota)
);
CREATE INDEX ix_tc_event ON ticket_categories(event_id);

CREATE TABLE bookings (
    id INT IDENTITY PRIMARY KEY,
    booking_code VARCHAR(30) NOT NULL UNIQUE,
    user_id INT NOT NULL REFERENCES users(id),
    event_id INT NOT NULL REFERENCES events(id),
    booker_name NVARCHAR(100) NOT NULL,
    booker_email VARCHAR(150) NOT NULL,
    booker_phone VARCHAR(30) NULL,
    attendee_names NVARCHAR(MAX) NULL,                   -- one name per line (optional)
    booking_date DATETIME2(0) NOT NULL,
    subtotal DECIMAL(12,0) NOT NULL,
    admin_fee DECIMAL(12,0) NOT NULL,
    discount DECIMAL(12,0) NOT NULL DEFAULT 0,
    total_amount DECIMAL(12,0) NOT NULL,
    status VARCHAR(10) NOT NULL DEFAULT 'Pending',       -- Pending | Paid | Expired | Cancelled | Refunded
    expired_at DATETIME2(0) NOT NULL
);
CREATE INDEX ix_bookings_user ON bookings(user_id);
CREATE INDEX ix_bookings_event ON bookings(event_id);
CREATE INDEX ix_bookings_status ON bookings(status, expired_at);

CREATE TABLE booking_items (
    id INT IDENTITY PRIMARY KEY,
    booking_id INT NOT NULL REFERENCES bookings(id),
    ticket_category_id INT NOT NULL REFERENCES ticket_categories(id),
    quantity INT NOT NULL CHECK (quantity >= 1),
    unit_price DECIMAL(12,0) NOT NULL,                   -- price snapshot at booking time
    subtotal DECIMAL(12,0) NOT NULL
);

CREATE TABLE payments (
    id INT IDENTITY PRIMARY KEY,
    booking_id INT NOT NULL REFERENCES bookings(id),
    payment_reference VARCHAR(40) NOT NULL,
    payment_method VARCHAR(30) NOT NULL,
    amount DECIMAL(12,0) NOT NULL,
    payment_status VARCHAR(10) NOT NULL DEFAULT 'Pending', -- Pending | Paid | Failed | Expired | Refunded
    paid_at DATETIME2(0) NULL,
    created_at DATETIME2(0) NOT NULL
);
CREATE UNIQUE INDEX ux_payment_ref ON payments(payment_reference);
CREATE INDEX ix_payments_booking ON payments(booking_id);

CREATE TABLE e_tickets (
    id INT IDENTITY PRIMARY KEY,
    booking_item_id INT NOT NULL REFERENCES booking_items(id),
    ticket_code VARCHAR(30) NOT NULL UNIQUE,
    attendee_name NVARCHAR(100) NOT NULL,
    attendee_email VARCHAR(150) NOT NULL,
    qr_token VARCHAR(64) NOT NULL UNIQUE,                -- random, not guessable
    status VARCHAR(10) NOT NULL DEFAULT 'Valid',         -- Valid | Used | Cancelled
    issued_at DATETIME2(0) NOT NULL
);

CREATE TABLE check_ins (
    id INT IDENTITY PRIMARY KEY,
    e_ticket_id INT NOT NULL REFERENCES e_tickets(id),
    officer_id INT NOT NULL REFERENCES users(id),
    checkin_time DATETIME2(0) NOT NULL,
    status VARCHAR(10) NOT NULL DEFAULT 'success'
);
CREATE UNIQUE INDEX ux_checkin_ticket ON check_ins(e_ticket_id);   -- a ticket can only be checked in once

CREATE TABLE payment_logs (
    id INT IDENTITY PRIMARY KEY,
    payment_id INT NULL REFERENCES payments(id),
    gateway_event_id VARCHAR(60) NULL,
    payload NVARCHAR(MAX) NOT NULL,
    signature_valid BIT NOT NULL,
    processed_at DATETIME2(0) NOT NULL
);
-- idempotency / replay protection: a verified gateway event is processed only once
CREATE UNIQUE INDEX ux_paylog_event ON payment_logs(gateway_event_id)
    WHERE signature_valid = 1 AND gateway_event_id IS NOT NULL;

CREATE TABLE activity_logs (
    id INT IDENTITY PRIMARY KEY,
    user_id INT NULL REFERENCES users(id),
    activity VARCHAR(60) NOT NULL,
    description NVARCHAR(255) NULL,
    ip_address VARCHAR(45) NULL,
    created_at DATETIME2(0) NOT NULL
);

CREATE TABLE event_officers (
    id INT IDENTITY PRIMARY KEY,
    event_id INT NOT NULL REFERENCES events(id),
    officer_id INT NOT NULL REFERENCES users(id),
    assigned_at DATETIME2(0) NOT NULL,
    CONSTRAINT ux_event_officer UNIQUE (event_id, officer_id)
);
GO

/* ---------------- Seed data ---------------- */
INSERT INTO roles(role_name, description) VALUES
 ('admin', N'Super Admin'), ('organizer', N'Event Organizer'), ('officer', N'Ticket Officer'), ('customer', N'Customer');

INSERT INTO users(role_id, name, email, password, phone, status, created_at, updated_at) VALUES
 (1, N'Super Admin',   'admin@tiketin.test',     '$2y$10$NAsbw78gV.HXpVMa1pvmlO1I/dYqGGtRE/DBzGqfBitC5mC2I7Bg.', '081100000001', 'active', GETDATE(), GETDATE()),
 (2, N'Organizer One', 'organizer@tiketin.test', '$2y$10$NAsbw78gV.HXpVMa1pvmlO1I/dYqGGtRE/DBzGqfBitC5mC2I7Bg.', '081100000002', 'active', GETDATE(), GETDATE()),
 (3, N'Officer One',   'officer@tiketin.test',   '$2y$10$NAsbw78gV.HXpVMa1pvmlO1I/dYqGGtRE/DBzGqfBitC5mC2I7Bg.', '081100000003', 'active', GETDATE(), GETDATE()),
 (4, N'Customer One',  'customer@tiketin.test',  '$2y$10$NAsbw78gV.HXpVMa1pvmlO1I/dYqGGtRE/DBzGqfBitC5mC2I7Bg.', '081100000004', 'active', GETDATE(), GETDATE());

INSERT INTO event_categories(category_name, description) VALUES
 (N'Seminar & Workshop', NULL), (N'Concert & Performance', NULL), (N'Education', NULL),
 (N'Festival & Exhibition', NULL), (N'Community', NULL);

DECLARE @d DATE = CAST(GETDATE() AS DATE);
INSERT INTO events(organizer_id, category_id, event_name, slug, description, event_date, start_time, end_time, venue, address, status, created_at, updated_at) VALUES
 (2, 1, N'Tech Seminar 2027', 'tech-seminar-2027', N'A full-day seminar on web, cloud and AI.', DATEADD(DAY, 30, @d), '09:00', '16:00', N'Grand Ballroom', N'Jl. Raya No. 1, Surabaya', 'published', GETDATE(), GETDATE()),
 (2, 2, N'Jazz Night Live',    'jazz-night-live',  N'An evening of live jazz under the stars.',      DATEADD(DAY, 45, @d), '19:00', '22:30', N'City Park Stage', N'Jl. Taman Kota No. 5, Surabaya', 'published', GETDATE(), GETDATE()),
 (2, 3, N'Draft Workshop',     'draft-workshop',   N'Not published yet.',                            DATEADD(DAY, 60, @d), '10:00', '12:00', N'Room 101', N'Campus Street 10', 'draft', GETDATE(), GETDATE());

INSERT INTO ticket_categories(event_id, ticket_name, price, quota, max_per_order, sale_start, sale_end, status) VALUES
 (1, N'Early Bird', 100000,  10, 5, DATEADD(DAY, -10, GETDATE()), DATEADD(DAY, 20, GETDATE()), 'active'),
 (1, N'Regular',    150000, 100, 5, DATEADD(DAY,  -1, GETDATE()), DATEADD(DAY, 29, GETDATE()), 'active'),
 (1, N'VIP',        250000,   2, 4, DATEADD(DAY,  -1, GETDATE()), DATEADD(DAY, 29, GETDATE()), 'active'),
 (2, N'Regular',    200000, 200, 6, DATEADD(DAY,  -1, GETDATE()), DATEADD(DAY, 44, GETDATE()), 'active'),
 (3, N'Regular',     50000,  30, 3, DATEADD(DAY,  -1, GETDATE()), DATEADD(DAY, 59, GETDATE()), 'active');

INSERT INTO event_officers(event_id, officer_id, assigned_at) VALUES (1, 3, GETDATE()), (2, 3, GETDATE());
GO

/* ---------------- Promo codes (same as database/promo_codes.sql, for fresh installs) ---------------- */
CREATE TABLE promo_codes (
    id INT IDENTITY PRIMARY KEY,
    code VARCHAR(30) NOT NULL UNIQUE,                    -- stored uppercase, matched case-insensitively
    discount_type VARCHAR(10) NOT NULL CHECK (discount_type IN ('percent', 'fixed')),
    discount_value DECIMAL(12,2) NOT NULL CHECK (discount_value > 0),
    max_discount DECIMAL(12,0) NULL,                     -- cap for percent discounts (NULL = no cap)
    min_purchase DECIMAL(12,0) NOT NULL DEFAULT 0,       -- minimum ticket subtotal
    quota INT NULL,                                      -- NULL = unlimited
    used_count INT NOT NULL DEFAULT 0 CHECK (used_count >= 0),
    valid_from DATETIME2(0) NOT NULL,
    valid_until DATETIME2(0) NOT NULL,
    is_active BIT NOT NULL DEFAULT 1,
    created_at DATETIME2(0) NULL,
    updated_at DATETIME2(0) NULL
);
ALTER TABLE bookings ADD promo_code_id INT NULL CONSTRAINT fk_bookings_promo_code REFERENCES promo_codes(id);
GO

DECLARE @today DATETIME2(0) = CAST(CAST(GETDATE() AS DATE) AS DATETIME2(0));
INSERT INTO promo_codes(code, discount_type, discount_value, max_discount, min_purchase, quota, valid_from, valid_until, is_active, created_at, updated_at) VALUES
 ('TIKETIN10', 'percent', 10,    25000, 0, NULL, @today, '2027-12-31 23:59:59', 1, GETDATE(), GETDATE()),
 ('HEMAT20K',  'fixed',   20000, NULL,  0, NULL, @today, '2027-12-31 23:59:59', 1, GETDATE(), GETDATE()),
 ('TECH2027',  'percent', 20,    27000, 0, NULL, @today, '2027-12-31 23:59:59', 1, GETDATE(), GETDATE());
GO
