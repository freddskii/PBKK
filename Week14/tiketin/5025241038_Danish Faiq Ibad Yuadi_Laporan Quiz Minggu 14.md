# TIKETIN - Online Ticket Booking & Management System

Quiz (Minggu 14) -  Pemrograman Berbasis Kerangka Kerja (PBKK) 2026

## Identitas

| NRP        | Nama                   |
|------------|------------------------|
| 5025241038 | Danish Faiq Ibad Yuadi |
| 5025241100 | Liem, Alfred Haryanto |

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

## Akun Demo

| Role            | Email | Password |
|-----------------|-------|----------|
| Super Admin     | admin@tiketin.test       | password123          |
| Event Organizer | organizer@tiketin.test       | password123         |
| Ticket Officer  | officer@tiketin.test       | password123         |
| Customer        | customer@tiketin.test       | password123         |

------------------------------------------------------------------------

## 1. Halaman Utama

Halaman utama menampilkan pencarian acara, kategori, acara mendatang, dan
acara terbaru.

<img width="1917" height="927" alt="Screenshot 2026-12-09 095316" src="https://github.com/user-attachments/assets/0f80cc91-c2bb-4201-9e4d-648bb1a3e6ac" />

------------------------------------------------------------------------

## 2. Detail Acara

Halaman detail menampilkan kategori acara, jadwal, lokasi, deskripsi, serta
daftar kategori tiket beserta harga, batas pembelian, dan sisa kuota.

<img width="1917" height="927" alt="Screenshot 2026-12-09 095417" src="https://github.com/user-attachments/assets/1455b3a8-8b0a-4517-b6d9-7a3b639457db" />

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

<img width="1917" height="930" alt="Screenshot 2026-12-09 095633" src="https://github.com/user-attachments/assets/a3f05392-c682-4eec-9d77-189782b97226" />

------------------------------------------------------------------------

## 4. Validasi Kode Promo

Kode promo tidak membedakan huruf besar dan kecil (`tech2027` sama dengan
`TECH2027`). Kode yang tidak terdaftar, tidak aktif, di luar masa berlaku, atau
kuotanya habis akan ditolak dengan pesan kesalahan pada form.

<img width="1917" height="930" alt="Screenshot 2026-12-09 095714" src="https://github.com/user-attachments/assets/14db15ff-1fde-4116-9938-5663867090e6" />

------------------------------------------------------------------------

## 5. Detail Booking

Setelah pemesanan dibuat, halaman detail booking menampilkan kode booking,
rincian tiket, serta baris **Discount (KODE)** sesuai kode promo yang dipakai.

<img width="1916" height="925" alt="Screenshot 2026-12-09 095749" src="https://github.com/user-attachments/assets/48f9f761-7086-4998-abe2-932ab1a532dc" />

------------------------------------------------------------------------

## 6. Pembayaran

Setelah mengecek detail booking, halaman pembayaran akan ditampilkan untuk menyelesaikan pembayaran dari pihak customer.

<img width="1917" height="927" alt="Screenshot 2026-12-09 095815" src="https://github.com/user-attachments/assets/29d2db9d-8b55-4123-8963-a831d465e49b" />

------------------------------------------------------------------------

## 7. E-Ticket

Setelah pembayaran berhasil, e-ticket dengan QR Code tersedia di akun customer.

<img width="1917" height="930" alt="Screenshot 2026-12-09 095859" src="https://github.com/user-attachments/assets/1d91ad8b-f847-4a2a-8fde-51b56e1e0ead" />

------------------------------------------------------------------------

## 8. Dashboard Admin

<img width="1917" height="926" alt="Screenshot 2026-12-09 095944" src="https://github.com/user-attachments/assets/6395d097-e724-4613-9de6-2abe0efabe38" />

------------------------------------------------------------------------

## 9. Kelola Acara dan Tiket

<img width="1917" height="927" alt="Screenshot 2026-12-09 100009" src="https://github.com/user-attachments/assets/41bd88f6-7f4d-451b-8bd1-b1dbb0020119" />

------------------------------------------------------------------------

## 10. Validasi Tiket (Check-in)

Petugas memindai QR Code. Tiket valid berhasil check-in, sedangkan tiket yang
sudah digunakan ditolak.

<img width="1917" height="931" alt="Screenshot 2026-12-09 100522" src="https://github.com/user-attachments/assets/35bc9049-a53f-4031-81f7-a29e2a7c0a42" />

<img width="1917" height="928" alt="Screenshot 2026-12-09 100533" src="https://github.com/user-attachments/assets/c8e94966-10f2-4fff-90bf-9008907cd208" />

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

**Kode promo.** Diskon selalu dihitung ulang di server saat booking dibuat.
Diskon tidak pernah melebihi subtotal dan tidak memotong biaya admin.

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
