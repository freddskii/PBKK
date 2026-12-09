# Laporan Quiz Minggu 14 – Aplikasi TIKETIN

| NRP        | Nama                   |
|------------|------------------------|
| 5025241038 | Danish Faiq Ibad Yuadi |
| 5025241100 | Liem, Alfred Haryanto |

---

## 1. Deskripsi Aplikasi

TIKETIN adalah aplikasi web pemesanan dan pengelolaan tiket acara yang dibuat berdasarkan *Product Requirements Document* (PRD) TIKETIN. Pelanggan dapat mencari acara, memesan tiket, membayar, dan menerima e-ticket ber-QR Code, sedangkan pengelola dapat mengatur acara, memantau transaksi, dan melakukan check-in.

## 2. Teknologi

| Komponen | Teknologi |
|---|---|
| Backend | CodeIgniter 4, PHP 8.2+ |
| Database | SQL Server LocalDB |
| Frontend | HTML, CSS, JavaScript, Bootstrap 5 |
| Library | Dompdf (PDF), PhpSpreadsheet (Excel), endroid/qr-code (QR), Chart.js (grafik) |

> PRD menyarankan MySQL/MariaDB. Pada implementasi ini database diganti dengan SQL Server LocalDB.

## 3. Arsitektur

Aplikasi memakai pola MVC dengan tambahan *Service Layer*:

- **Controller** menerima request dan mengirim response.
- **Service** (`BookingService`, `PaymentService`, `TicketService`, `ReportService`) menyimpan logika bisnis.
- **Model** mengakses database.
- **View** menampilkan antarmuka.
- **Filter** (`RoleFilter`) membatasi akses berdasarkan role.

Database terdiri dari 14 tabel: 13 tabel sesuai PRD (antara lain `users`, `events`, `ticket_categories`, `bookings`, `payments`, `e_tickets`, `check_ins`) dan 1 tabel tambahan `promo_codes`.

### Struktur Project

```text
tiketin/
├── app/
│   ├── Commands/           # perintah tiketin:expire
│   ├── Config/             # Routes.php, Filters.php, Database.php, Tiketin.php
│   ├── Controllers/        # Auth, Event, Booking, Payment, ETicket, Validation, Report, dll.
│   ├── Filters/            # RoleFilter (RBAC)
│   ├── Helpers/            # fungsi bantu
│   ├── Models/             # model data
│   ├── Services/           # Booking, Payment, Ticket, Report
│   └── Views/              # tampilan
├── database/
│   ├── tiketin.sql         # skema lengkap + data awal
│   └── promo_codes.sql     # tambahan tabel kode promo
├── img/                    # screenshot laporan
├── public/                 # entry point web
├── .env
└── spark
```

## 4. Role Pengguna

| Role | Hak Akses |
|---|---|
| Super Admin | Seluruh data: pengguna, acara, transaksi, laporan |
| Organizer | Acara miliknya, tiket, transaksi, laporan |
| Ticket Officer | Check-in pada acara yang ditugaskan |
| Customer | Pemesanan, pembayaran, e-ticket, riwayat |


### Akun Demo

Semua akun memakai password `password123`.

| Role | Email |
|---|---|
| Super Admin | admin@tiketin.test |
| Organizer | organizer@tiketin.test |
| Ticket Officer | officer@tiketin.test |
| Customer | customer@tiketin.test |

## 5. Tampilan dan Fitur

### 5.1 Halaman Utama
Menampilkan pencarian acara, filter kategori, dan daftar acara beserta harga dan sisa tiket.

![Halaman utama](img/01_home.png)

### 5.2 Detail Acara
Pelanggan memilih kategori dan jumlah tiket, lalu mengisi data pemesan.

![Detail acara](img/02_detailAcara.png)

### 5.3 Kode Promo
Kode promo bersifat opsional dan tidak membedakan huruf besar/kecil. Contoh untuk 2 tiket VIP (subtotal Rp500.000, biaya admin Rp5.000):

| Kode | Diskon | Total |
|---|---|---|
| `TIKETIN10` | 10%, maksimal Rp25.000 | Rp480.000 |
| `HEMAT20K` | Potongan Rp20.000 | Rp485.000 |
| `TECH2027` | 20%, maksimal Rp27.000 | Rp478.000 |

Perhitungan dengan `TIKETIN10`:

**Total = Subtotal + Biaya Admin − Diskon = Rp500.000 + Rp5.000 − Rp25.000 = Rp480.000**

![Kode promo berhasil](img/03_promoCheckout.png)

Kode yang tidak terdaftar, tidak aktif, di luar masa berlaku, atau kuotanya habis akan ditolak. Pada contoh berikut, kode tidak terdaftar ditolak dan total tidak berubah.

![Kode promo tidak valid](img/04_promoNotValid.png)

### 5.4 Booking
Sistem membuat kode booking unik berstatus **Pending**, mereservasi stok, dan memberi batas bayar 15 menit.

![Detail booking](img/05_bookingDetail.png)

### 5.5 Pembayaran
Pembayaran memakai *sandbox gateway* (simulasi) yang mengirim callback bertanda tangan HMAC-SHA256.

![Pembayaran pending](img/06_payment.png)

Setelah callback terverifikasi, status menjadi **Paid** dan e-ticket diterbitkan.

![Pembayaran berhasil](img/06.2_paymentv2.png)

### 5.6 E-Ticket
Setiap tiket memiliki kode dan QR Code unik serta dapat diunduh sebagai PDF.

![E-ticket](img/07_eticket.png)

### 5.7 Dashboard Admin
Menampilkan jumlah acara, tiket terjual, pendapatan, check-in, grafik penjualan, dan transaksi terbaru.

![Dashboard admin](img/08_dashboardAdmin.png)

### 5.8 Kelola Acara
Admin/Organizer dapat menambah, mengubah, dan mengarsipkan acara serta mengatur tiket dan petugas.

![Kelola acara](img/09_kelolaAcara.png)

### 5.9 Check-in QR Code
Petugas memindai QR Code atau memasukkan token. Tiket yang valid diterima.

![Check-in berhasil](img/10_scanSuccess.png)

Tiket yang sudah digunakan ditolak.

![Check-in ditolak](img/11_scanFailed.png)

### 5.10 Laporan
Tersedia 7 jenis laporan (acara, penjualan, pembayaran, pendapatan, kategori tiket, peserta, kehadiran) yang dapat diekspor ke PDF atau Excel.

## 6. Logika Bisnis dan Keamanan

- **Anti-overselling:** stok tersedia = kuota − direservasi − terjual, diperbarui secara atomik dalam transaksi database.
- **Booking kedaluwarsa:** stok dan kuota promo dikembalikan.
- **Diskon:** selalu dihitung ulang di server, bukan diambil dari form.
- **Callback pembayaran:** tanda tangan dan nominal diperiksa; callback ganda tidak menerbitkan tiket dua kali.
- **QR Code:** berisi token acak dan hanya dapat dipakai satu kali.
- **Keamanan:** password di-hash, proteksi CSRF, *query binding*, *output escaping*, dan RBAC.

## 7. Hasil Pengujian

| No | Skenario | Hasil |
|---|---|---|
| 1 | Memakai kode promo valid | Berhasil, diskon diterapkan |
| 2 | Memakai kode promo tidak valid | Berhasil ditolak |
| 3 | Customer memesan tiket | Booking berstatus Pending |
| 4 | Simulasi pembayaran | Status Paid, e-ticket terbit |
| 5 | Scan tiket valid | Check-in berhasil |
| 6 | Scan ulang tiket yang sama | Ditolak |

## 8. Kesimpulan

Alur utama TIKETIN, mulai dari pemesanan, pembayaran, penerbitan e-ticket, hingga check-in, berjalan sesuai kebutuhan PRD. Fitur kode promo, yang pada PRD termasuk pengembangan lanjutan, juga sudah ditambahkan. Keterbatasan saat ini adalah pembayaran masih berupa simulasi, sehingga pengembangan berikutnya adalah integrasi *payment gateway* asli.

## 9. Cara Menjalankan Project

**Kebutuhan:** PHP 8.2+ (ekstensi `intl`, `mbstring`, `curl`, `openssl`, `fileinfo`, `gd`, `zip`, `xml`, `dom`, `sqlsrv`), Microsoft ODBC Driver 18, Composer, dan SQL Server LocalDB.

1. Pasang dependensi:

   ```text
   composer install
   ```

2. Jalankan `database/tiketin.sql` pada `(localdb)\MSSQLLocalDB`. Skrip ini membuat database `TiketinDB` beserta data awal. **Perhatian:** jika `TiketinDB` sudah ada, database tersebut dihapus dan dibuat ulang.

   Untuk database lama yang belum memiliki kode promo, cukup jalankan:

   ```text
   sqlcmd -S "(localdb)\MSSQLLocalDB" -E -d TiketinDB -b -i database\promo_codes.sql
   ```

3. Koneksi database sudah diatur di `app/Config/Database.php` (Windows Authentication).

4. Jalankan aplikasi, lalu buka `http://localhost:8080`:

   ```text
   php spark serve
   ```
