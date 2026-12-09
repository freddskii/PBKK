/* TIKETIN - promo codes (discount vouchers) for an EXISTING TiketinDB.
   Safe to re-run: every object/row is created only if it is missing.
   sqlcmd -S "(localdb)\MSSQLLocalDB" -E -d TiketinDB -b -i database\promo_codes.sql */
USE TiketinDB;
GO

IF OBJECT_ID('promo_codes', 'U') IS NULL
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
GO

IF COL_LENGTH('bookings', 'discount') IS NULL
    ALTER TABLE bookings ADD discount DECIMAL(12,0) NOT NULL DEFAULT 0;
IF COL_LENGTH('bookings', 'promo_code_id') IS NULL
    ALTER TABLE bookings ADD promo_code_id INT NULL;     -- the applied amount itself is snapshotted in bookings.discount
GO

IF OBJECT_ID('fk_bookings_promo_code', 'F') IS NULL
    ALTER TABLE bookings ADD CONSTRAINT fk_bookings_promo_code FOREIGN KEY (promo_code_id) REFERENCES promo_codes(id);
GO

DECLARE @today DATETIME2(0) = CAST(CAST(GETDATE() AS DATE) AS DATETIME2(0));
IF NOT EXISTS (SELECT 1 FROM promo_codes WHERE code = 'TIKETIN10')
    INSERT INTO promo_codes(code, discount_type, discount_value, max_discount, min_purchase, quota, valid_from, valid_until, is_active, created_at, updated_at)
    VALUES ('TIKETIN10', 'percent', 10, 25000, 0, NULL, @today, '2027-12-31 23:59:59', 1, GETDATE(), GETDATE());
IF NOT EXISTS (SELECT 1 FROM promo_codes WHERE code = 'HEMAT20K')
    INSERT INTO promo_codes(code, discount_type, discount_value, max_discount, min_purchase, quota, valid_from, valid_until, is_active, created_at, updated_at)
    VALUES ('HEMAT20K', 'fixed', 20000, NULL, 0, NULL, @today, '2027-12-31 23:59:59', 1, GETDATE(), GETDATE());
IF NOT EXISTS (SELECT 1 FROM promo_codes WHERE code = 'TECH2027')
    INSERT INTO promo_codes(code, discount_type, discount_value, max_discount, min_purchase, quota, valid_from, valid_until, is_active, created_at, updated_at)
    VALUES ('TECH2027', 'percent', 20, 27000, 0, NULL, @today, '2027-12-31 23:59:59', 1, GETDATE(), GETDATE());
GO
