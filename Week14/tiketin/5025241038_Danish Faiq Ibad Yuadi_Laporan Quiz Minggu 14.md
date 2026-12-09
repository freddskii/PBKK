<!--
  CATATAN SEBELUM DIKUMPULKAN (hapus blok ini setelah dicek):
  - Bagian bertanda "(cek)" diisi/disesuaikan dengan aplikasi yang sebenarnya.
  - Hapus bagian fitur/dokumentasi yang ternyata tidak ada di aplikasi.
  - Ganti setiap baris "Sisipkan screenshot" dengan gambar (drag gambar ke editor README di GitHub).
-->

# TIKETIN — Online Ticket Booking & Management System

Quiz — Pemrograman Berbasis Kerangka Kerja (PBKK) 2026

## Identitas

| NRP        | Nama                   |
|------------|------------------------|
| 5025241038 | Danish Faiq Ibad Yuadi |

## Tentang Aplikasi

Aplikasi web pemesanan dan pengelolaan tiket acara berbasis **CodeIgniter 4**,
**PHP**, dan **SQL Server LocalDB**, dibangun berdasarkan dokumen
*PRD Aplikasi TIKETIN*.

## Deskripsi

**TIKETIN** membantu pelanggan mencari acara, memilih tiket, melakukan pemesanan
dan pembayaran, lalu memperoleh **e-ticket ber-QR Code**. Di sisi pengelola,
TIKETIN menyediakan dashboard untuk mengelola acara, kategori tiket, transaksi,
validasi tiket saat check-in, dan laporan.

Aplikasi memiliki empat peran pengguna sesuai PRD:

| Role               | Hak akses                                                       |
|--------------------|-----------------------------------------------------------------|
| **Super Admin**    | Akses penuh: pengguna, acara, transaksi, dan laporan            |
| **Event Organizer**| Mengelola acara miliknya, kategori tiket, dan laporan acara     |
| **Ticket Officer** | Memindai QR Code dan memvalidasi tiket                          |
| **Customer**       | Mencari acara, memesan, membayar, dan mengunduh e-ticket        |

## Fitur

-   Registrasi, login, logout, dan pembatasan akses per role
-   Daftar acara, pencarian, dan filter kategori
-   Detail acara beserta kategori tiket, harga, dan sisa kuota
-   Pemesanan tiket dengan reservasi stok dan batas waktu pembayaran
-   **Kode promo / voucher diskon saat checkout**
-   Pembayaran dan verifikasi status pembayaran
-   E-ticket dengan QR Code
-   Validasi QR Code saat check-in; tiket yang sudah dipakai ditolak
-   Dashboard dan laporan *(cek)*

## Teknologi yang Digunakan

-   **Framework:** CodeIgniter 4.7
-   **Language:** PHP 8.4
-   **Database:** Microsoft SQL Server LocalDB (driver `sqlsrv`)
-   **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5 *(cek)*
-   **IDE:** Visual Studio Code

## Struktur Project

``` text
tiketin/
├── app/
│   ├── Config/Routes.php           # routing aplikasi
│   ├── Controllers/                # controller (Booking, Event, Auth, ...)
│   ├── Models/                     # model data
│   ├── Services/BookingService.php # logika booking, stok, dan kode promo
│   └── Views/                      # tampilan
├── database/
│   ├── tiketin.sql                 # skema lengkap + data awal
│   └── promo_codes.sql             # tambahan tabel kode promo
├── public/
├── .env
└── spark
```

------------------------------------------------------------------------

# Dokumentasi Penggunaan

## Akun Demo *(cek)*

| Role            | Email | Password |
|-----------------|-------|----------|
| Super Admin     |       |          |
| Event Organizer |       |          |
| Ticket Officer  |       |          |
| Customer        |       |          |

------------------------------------------------------------------------

## 1. Halaman Utama

Halaman utama menampilkan pencarian acara, kategori, acara mendatang, dan
acara terbaru.

<!-- Sisipkan screenshot: 01-homepage -->

------------------------------------------------------------------------

## 2. Detail Acara

Halaman detail menampilkan kategori acara, jadwal, lokasi, deskripsi, serta
daftar kategori tiket beserta harga, batas pembelian, dan sisa kuota.

<!-- Sisipkan screenshot: 02-detail-acara -->

------------------------------------------------------------------------

## 3. Checkout dengan Kode Promo

Pada form pemesanan, customer dapat memasukkan **kode promo** (opsional) lalu
menekan **Apply** untuk melihat perkiraan diskon. Ringkasan pembayaran
menampilkan subtotal, diskon, biaya admin, dan total.

``` text
Total = (Harga × Jumlah) + Biaya Admin − Diskon
```

Kode promo yang tersedia:

| Kode        | Diskon                      |
|-------------|-----------------------------|
| `TIKETIN10` | 10%, maksimal Rp25.000      |
| `HEMAT20K`  | Potongan Rp20.000           |
| `TECH2027`  | 20%, maksimal Rp27.000      |

Contoh dengan 2 tiket VIP (subtotal Rp500.000) dan biaya admin Rp5.000:

| Kode        | Diskon                                  | Total     |
|-------------|-----------------------------------------|-----------|
| `TIKETIN10` | 10% = Rp50.000 → dibatasi **Rp25.000**  | Rp480.000 |
| `HEMAT20K`  | Rp20.000                                | Rp485.000 |
| `TECH2027`  | 20% = Rp100.000 → dibatasi **Rp27.000** | Rp478.000 |

<!-- Sisipkan screenshot: 03-checkout-promo -->

------------------------------------------------------------------------

## 4. Validasi Kode Promo

Kode promo tidak membedakan huruf besar dan kecil (`tech2027` sama dengan
`TECH2027`). Kode yang tidak terdaftar, tidak aktif, di luar masa berlaku, atau
kuotanya habis akan ditolak dengan pesan kesalahan pada form.

<!-- Sisipkan screenshot: 04-promo-tidak-valid -->

------------------------------------------------------------------------

## 5. Detail Booking

Setelah pemesanan dibuat, halaman detail booking menampilkan kode booking,
rincian tiket, serta baris **Discount (KODE)** sesuai kode promo yang dipakai.

<!-- Sisipkan screenshot: 05-detail-booking -->

------------------------------------------------------------------------

## 6. Pembayaran *(cek)*

<!-- Jelaskan alur pembayaran pada aplikasi. -->

<!-- Sisipkan screenshot: 06-pembayaran -->

------------------------------------------------------------------------

## 7. E-Ticket *(cek)*

Setelah pembayaran berhasil, e-ticket dengan QR Code tersedia di akun customer.

<!-- Sisipkan screenshot: 07-eticket -->

------------------------------------------------------------------------

## 8. Dashboard Admin *(cek)*

<!-- Sisipkan screenshot: 08-dashboard-admin -->

------------------------------------------------------------------------

## 9. Kelola Acara dan Tiket *(cek)*

<!-- Sisipkan screenshot: 09-kelola-acara -->

------------------------------------------------------------------------

## 10. Validasi Tiket (Check-in) *(cek)*

Petugas memindai QR Code. Tiket valid berhasil check-in, sedangkan tiket yang
sudah digunakan ditolak.

<!-- Sisipkan screenshot: 10-scan-berhasil -->

<!-- Sisipkan screenshot: 11-scan-ditolak -->

------------------------------------------------------------------------

## 11. Laporan *(cek)*

<!-- Sisipkan screenshot: 12-laporan -->

------------------------------------------------------------------------

# Cara Menjalankan Project

## Kebutuhan

-   PHP 8.2 atau lebih baru dengan ekstensi `intl`, `sqlsrv`, dan `pdo_sqlsrv`
-   Microsoft ODBC Driver for SQL Server
-   SQL Server LocalDB (terpasang bersama Visual Studio)
-   Composer

## Langkah

1.  **Pasang dependensi:**

``` text
composer install
```

2.  **Siapkan database.** Buat database `TiketinDB` pada
    `(localdb)\MSSQLLocalDB`, lalu jalankan `database/tiketin.sql`.
    Jika database sudah ada sebelumnya, cukup jalankan file tambahan kode promo:

``` text
sqlcmd -S "(localdb)\MSSQLLocalDB" -E -d TiketinDB -i database\promo_codes.sql
```

3.  **Siapkan konfigurasi.** Salin `env` menjadi `.env`, lalu atur database:

``` text
database.default.hostname = (localdb)\MSSQLLocalDB
database.default.database = TiketinDB
database.default.username =
database.default.password =
database.default.DBDriver = SQLSRV
```

4.  **Jalankan aplikasi:**

``` text
php spark serve
```

5.  Buka `http://localhost:8080` di browser.

------------------------------------------------------------------------

# Catatan

**Kode promo.** Diskon selalu dihitung ulang di server saat booking dibuat,
sehingga nilai diskon dari browser tidak dipercaya. Pratinjau tombol **Apply**
hanya perkiraan. Diskon tidak pernah melebihi subtotal dan tidak memotong biaya
admin.

**Kuota promo atomik.** Pemakaian kode promo dicatat dalam transaksi yang sama
dengan pembuatan booking menggunakan
`UPDATE ... WHERE quota IS NULL OR used_count < quota`, sehingga dua pembeli
yang memakai kode bersamaan tidak dapat melebihi kuota. Jika booking
kedaluwarsa atau dibatalkan, pemakaian kode promo dikembalikan bersama stok
tiket.

**Snapshot diskon.** Nilai diskon dan kode promo disimpan pada booking
(`discount`, `promo_code_id`), sehingga perubahan data promo di kemudian hari
tidak mengubah booking lama.

**Skrip database.** Tambahan tabel `promo_codes` disimpan terpisah di
`database/promo_codes.sql` dan aman dijalankan berulang kali. Isi yang sama
juga ditambahkan ke akhir `database/tiketin.sql` untuk instalasi baru.
