# Week 11: Authentication – ShopEase

| Nama | NRP | Mata Kuliah | Kelas |
| --- | --- | --- | --- |
| Liem, Alfred Haryanto | 5025241100 | Pemrograman Berbasis Kerangka Kerja | D |

## 1. Deskripsi

Latihan ini melanjutkan [Week 10](../Week10/README.md) dengan sistem autentikasi menggunakan session, migration, model, dan filter CodeIgniter 4.

Pengunjung dapat membuat akun customer dan masuk ke aplikasi. Akun admin dan operator disiapkan melalui seeder. Setiap role memiliki halaman tujuan berbeda, dan filter membatasi halaman yang dilindungi.

| Halaman | URL | Akses |
| --- | --- | --- |
| Beranda, Tentang, Kontak | `/`, `/about`, `/contact` | Umum |
| Daftar | `/register` | Pengunjung yang belum masuk |
| Login | `/login` | Pengunjung yang belum masuk |
| Akun | `/akun` | Semua pengguna yang sudah masuk |
| Dashboard admin | `/admin` | Admin |
| Pesanan | `/admin/orders` | Admin dan operator |
| Logout | `POST /logout` | Semua pengguna yang sudah masuk |

ShopEase dikerjakan bertahap selama tiga minggu. Setiap minggu melanjutkan kode minggu sebelumnya dengan layout, URL, tabel akun, dan akun demo yang sama.

| Minggu | Topik | Tambahan | Database |
| --- | --- | --- | --- |
| [Week 10](../Week10/README.md) | Routing, Controller, View | Beranda, Tentang, Kontak | Belum ada |
| **Week 11** | Authentication | Daftar, login, logout, role | `users` |
| [Week 12](../Week12/README.md) | CRUD dan transaksi | Katalog, keranjang, checkout, pesanan, panel admin | 12 tabel |

## 2. Alur Autentikasi

1. Pengunjung mendaftar. Registrasi publik selalu membuat akun dengan role `customer`.
2. `AuthController` memvalidasi data. Kata sandi disimpan sebagai hash.
3. Saat login, aplikasi mencari akun berdasarkan email dan memeriksa kata sandi dengan `password_verify()`.
4. Jika berhasil, ID session dibuat ulang dan `user_id`, `role`, serta `name` disimpan di session.
5. Customer diarahkan ke Beranda, admin ke `/admin`, dan operator ke `/admin/orders`.
6. `AuthFilter` membaca ulang akun dari database, lalu memeriksa status aktif dan role.
7. Logout dilakukan dengan POST yang dilindungi CSRF; data session dihapus dan ID session diperbarui.

`GuestFilter` mengarahkan pengguna yang sudah login dari halaman daftar dan login ke `/akun`.

## 3. Route, Controller, dan View

Route Week 10 tetap digunakan. Route tambahan:

| Method | URL | Controller | Filter | Fungsi |
| --- | --- | --- | --- | --- |
| GET | `/register` | `AuthController::register` | `guest` | Formulir daftar |
| POST | `/register` | `AuthController::store` | `guest` | Menyimpan akun customer |
| GET | `/login` | `AuthController::login` | `guest` | Formulir login |
| POST | `/login` | `AuthController::attempt` | `guest` | Memeriksa kredensial |
| POST | `/logout` | `AuthController::logout` | `auth` | Mengakhiri sesi |
| GET | `/akun` | `AccountController::index` | `auth` | Informasi akun |
| GET | `/admin` | `Admin\DashboardController::index` | `auth:admin` | Dashboard admin |
| GET | `/admin/orders` | `Admin\DashboardController::orders` | `auth:admin,operator` | Halaman pesanan |

Dashboard admin dan halaman pesanan masih berupa halaman contoh untuk memperlihatkan pembatasan role. Isinya dibuat pada Week 12.

## 4. Model, Filter, dan Keamanan

| Bagian | File | Tanggung jawab |
| --- | --- | --- |
| Model | `app/Models/UserModel.php` | Mengelola tabel `users` |
| Auth filter | `app/Filters/AuthFilter.php` | Memastikan pengguna login, aktif, dan rolenya sesuai |
| Guest filter | `app/Filters/GuestFilter.php` | Membatasi halaman daftar dan login |
| Migration | `app/Database/Migrations/2026-12-23-000001_CreateUsers.php` | Membuat tabel akun |
| Seeder | `app/Database/Seeds/UserSeeder.php` | Menambahkan akun demo |

Formulir memakai token CSRF. Email harus unik, kata sandi minimal 8 karakter berisi huruf dan angka, dan role tidak pernah diambil dari input. Pesan kegagalan login selalu sama agar keberadaan email tidak bocor.

### Hak Akses Berdasarkan Role

| Role | Dapat membuka | Ditolak (403) |
| --- | --- | --- |
| Customer | Halaman umum, `/akun` | `/admin`, `/admin/orders` |
| Operator | Halaman umum, `/akun`, `/admin/orders` | `/admin` |
| Admin | Halaman umum, `/akun`, `/admin`, `/admin/orders` | – |

Pengunjung yang belum login diarahkan ke halaman login saat membuka halaman terlindungi.

## 5. Database dan Akun Demo

| Kolom `users` | Keterangan |
| --- | --- |
| `id` | ID akun |
| `name` | Nama pengguna |
| `email` | Email unik untuk login |
| `phone` | Nomor telepon opsional |
| `password_hash` | Hash kata sandi |
| `role` | `customer`, `admin`, atau `operator` |
| `is_active` | Status akun aktif |
| `created_at`, `updated_at` | Waktu pembuatan dan perubahan |

| Role | Email | Kata sandi |
| --- | --- | --- |
| Admin | `admin@shopease.test` | `Admin123!` |
| Operator | `operator@shopease.test` | `Operator123!` |
| Customer | `customer@shopease.test` | `Customer123!` |

Seeder aman dijalankan berulang kali. Kata sandi di atas hanya untuk demo lokal.

## 6. Persiapan dan Menjalankan Aplikasi

Persyaratan:

- PHP 8.2 atau lebih baru dengan ekstensi `intl`, `mbstring`, dan `mysqli`
- Composer
- MySQL atau MariaDB

```bash
cd Week11/shopease
composer install                 # jika folder vendor belum ada
cp .env.example .env             # jika .env belum ada; sesuaikan user/password database
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS db_shopease;"
php spark migrate
php spark db:seed DatabaseSeeder
php spark serve                  # http://localhost:8080
```

`.env.example` memakai user database `shopease` dengan password `shopease`. Pada XAMPP biasanya diganti menjadi `root` tanpa password.

## 7. Desain Antarmuka

Tampilan memakai **Bootstrap 5** (CDN, sehingga perlu koneksi internet) dan responsif untuk desktop maupun ponsel. Ketiga minggu memakai layout yang sama di `app/Views/layouts/main.php`.

| Elemen | Warna Bootstrap |
| --- | --- |
| Navbar dan footer | `dark` |
| Latar halaman | `light` |
| Panel utama, harga, dan tombol daftar | `success` |

## 8. Dokumentasi Tampilan

### Halaman umum dan registrasi

![Beranda sebelum login](documentation/beranda.png)

![Formulir daftar](documentation/daftar.png)

![Email sudah digunakan](documentation/email-ganda.png)

![Akun berhasil dibuat](documentation/daftar-sukses.png)

### Login dan akun customer

![Halaman login](documentation/login.png)

![Kata sandi salah](documentation/password-salah.png)

![Login berhasil](documentation/login-sukses.png)

![Halaman akun](documentation/akun.png)

![Setelah logout](documentation/logout.png)

### Hak akses berdasarkan role

![Dashboard admin](documentation/admin.png)

![Halaman operator](documentation/operator.png)

![Customer membuka /admin](documentation/akses-ditolak.png)

## 9. Struktur Proyek

```text
Week11/
├── README.md
├── documentation/
└── shopease/
    ├── app/
    │   ├── Config/          (Routes.php, Filters.php)
    │   ├── Controllers/     (Week 10 + AuthController, AccountController, Admin/DashboardController)
    │   ├── Database/        (Migrations/CreateUsers, Seeds/UserSeeder)
    │   ├── Filters/         (AuthFilter, GuestFilter)
    │   ├── Models/UserModel.php
    │   └── Views/           (frontend/, auth/, admin/, layouts/)
    ├── .env.example
    ├── composer.json
    └── spark
```
