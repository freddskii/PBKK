# Laporan PBKK Week 9

| Nama | NRP | Mata Kuliah | Kelas |
| --- | --- | --- | --- |
| Liem, Alfred Haryanto | 5025241100 | Pemrograman Berbasis Kerangka Kerja | D |

Laporan ini memuat dua proyek:

1. [Toko Online](#toko-online) — CodeIgniter 3, template SB Admin 2 (`toko_online/`).
2. [Tokobuah](#tokobuah) — CodeIgniter 4, materi PBKK 2-1 sampai 2-7 (`tokobuah/`).

# Toko Online

## Deskripsi

Pada latihan ini saya menggunakan **CodeIgniter 3.1.13** untuk membuat tahap awal aplikasi toko online dengan pola **Model–View–Controller (MVC)**. Latihan ini mengikuti video [Tutorial CodeIgniter #20: Persiapan dan Perancangan](https://www.youtube.com/watch?v=3v5fOQWUiuA) dari Framework Indonesia.

Tahap ini mencakup pemasangan CodeIgniter, pemasangan template **SB Admin 2**, pemecahan template menjadi beberapa view, dan perancangan tabel barang. Fitur toko seperti menampilkan produk, keranjang, dan login belum dibuat.

| Aplikasi | Folder | URL lokal | Database |
| --- | --- | --- | --- |
| Toko Online | `toko_online` | `http://localhost:8000` | `toko_online` (MySQL/MariaDB) |

## Daftar Isi

- [Sekilas CodeIgniter dan MVC](#sekilas-codeigniter-dan-mvc)
- [Lingkungan dan Persiapan](#lingkungan-dan-persiapan)
- [Menyiapkan Database](#menyiapkan-database)
- [Menjalankan Aplikasi](#menjalankan-aplikasi)
- [Fitur Utama](#fitur-utama)
- [Model Data](#model-data)
- [Dokumentasi Tampilan](#dokumentasi-tampilan)
- [Struktur Folder](#struktur-folder)

## Sekilas CodeIgniter dan MVC

CodeIgniter membagi tanggung jawab aplikasi menjadi tiga bagian. **Model** mengelola data, **View** menyusun tampilan, dan **Controller** menerima request lalu memilih view atau proses berikutnya.

Pada tahap ini, controller `Dashboard` menjadi halaman utama (`default_controller`) dan memuat empat view secara berurutan: `header`, `sidebar`, `dashboard`, dan `footer`. Model belum dibuat karena belum ada data yang ditampilkan.

## Lingkungan dan Persiapan

Perangkat yang diperlukan:

- PHP dengan ekstensi `mysqli` (diuji dengan PHP 8.3).
- MySQL atau MariaDB.

CodeIgniter dan SB Admin 2 sudah disertakan di dalam folder proyek, sehingga tidak perlu menjalankan `composer install`.

Konfigurasi bawaan dapat diganti melalui environment variable:

| Variable | Nilai bawaan |
| --- | --- |
| `DB_HOST` | `localhost` |
| `DB_PORT` | `3306` |
| `DB_USER` | `root` |
| `DB_PASS` | (kosong) |
| `DB_NAME` | `toko_online` |
| `APP_BASE_URL` | `http://localhost:8000/` |

## Menyiapkan Database

Dari folder `toko_online`, jalankan:

```bash
mysql -u root -p < database.sql
```

Skrip membuat database `toko_online` dan tabel `tb_barang`. Tabel masih kosong. File `database.sql` juga dapat diimpor melalui phpMyAdmin.

Database harus aktif saat aplikasi dibuka karena library `database` dimuat otomatis.

## Menjalankan Aplikasi

```bash
cd Week9/toko_online
php -S localhost:8000
```

Buka `http://localhost:8000`. Jika port diganti, sesuaikan `APP_BASE_URL`.

## Fitur Utama

- Template admin SB Admin 2 yang dipecah menjadi `header`, `sidebar`, dan `footer`.
- Sidebar dengan nama **TOKO ONLINE** dan lima kategori: Elektronik, Pakaian Pria, Pakaian Wanita, Pakaian Anak-anak, dan Peralatan Olahraga.
- Sidebar dapat diringkas dan tampilannya menyesuaikan layar kecil.
- Halaman dashboard masih kosong, sesuai akhir video.
- Tautan kategori, kotak pencarian, dan menu pengguna masih berupa tampilan dan belum berfungsi.

Perbedaan dengan video:

- Menggunakan CodeIgniter 3.1.13 (video: 3.1.10), dengan peringatan *deprecated* disembunyikan untuk PHP 8.2 ke atas.
- Skrip grafik tidak disertakan karena dashboard kosong.
- Foto profil memakai gambar lokal dari template.

## Model Data

```mermaid
erDiagram
    TB_BARANG {
        int id_brg PK
        varchar nama_brg
        varchar keterangan
        varchar kategori
        int harga
        int stok
        text gambar
    }
```

Tabel `tb_barang` menyimpan data barang yang akan dijual. Kategori masih disimpan sebagai teks, belum sebagai tabel terpisah.

## Dokumentasi Tampilan

- **Dashboard:**

![dashboard](./toko_online/Documentation/dashboard.png)

- **Sidebar diringkas:**

![sidebar diringkas](./toko_online/Documentation/sidebar-ringkas.png)

- **Tampilan layar kecil:**

![tampilan mobile](./toko_online/Documentation/mobile.png)

## Struktur Folder

```text
toko_online/
├── README.md
├── database.sql             # Skema database
├── index.php                # Entry point
├── application/
│   ├── config/              # Konfigurasi, autoload, dan rute
│   ├── controllers/         # Dashboard.php
│   └── views/
│       ├── dashboard.php
│       └── templates/       # header, sidebar, footer
├── assets/                  # CSS, JavaScript, gambar, dan library SB Admin 2
├── system/                  # Inti CodeIgniter
└── Documentation/           # Screenshot
```

---

# Tokobuah

## Deskripsi

Implementasi materi **PBKK 2-1 s.d. 2-7** dari blog Fajar Baskoro, berupa toko buah sederhana dengan halaman publik dan panel admin. Posting blog sebagian besar berisi garis besar dan gambar, sehingga rinciannya mengikuti tutorial petanikode.com yang ditautkan.

Tutorial tersebut umumnya memakai CodeIgniter 3; proyek ini memakai **CodeIgniter 4** dengan nama dan struktur yang mengikuti tutorial.

| Materi | Isi | Implementasi |
| --- | --- | --- |
| [2-1](https://fajarbaskoro.blogspot.com/2020/03/2-1-instalasi-dan-konfigurasi-ci.html) Instalasi dan konfigurasi | Pesan selamat datang berisi biodata | `.env`, `Page::index`, `site/home.php` |
| [2-2](https://fajarbaskoro.blogspot.com/2020/03/pbkk-2-2-fungsi-router-dan-controller.html) Router dan controller | Method `about` dan `contact` | `Config/Routes.php`, `Controllers/Page.php` |
| [2-3](https://fajarbaskoro.blogspot.com/2020/03/pbkk-2-3-menggunakan-bootstrap-untuk.html) Bootstrap untuk view | SB Admin | `public/css/sb-admin.css`, `public/js/sb-admin.js` |
| [2-4](https://fajarbaskoro.blogspot.com/2020/03/pbkk-2-4-menggunakan-template-bootstrap.html) Template | Partial navbar, sidebar, footer, dll. | `Views/admin/_partials/` |
| [2-5](https://fajarbaskoro.blogspot.com/2020/03/pbkk-2-5-mengenal-model-dan-crud.html) Model dan CRUD | CRUD produk | `ProductModel`, `Admin/Products` |
| [2-6](https://fajarbaskoro.blogspot.com/2020/03/pbkk-2-6-penanganan-file-upload.html) File upload | Avatar admin dan foto produk | `Admin/Setting`, `Admin/Products` |
| [2-7](https://fajarbaskoro.blogspot.com/2020/03/pbkk-2-7-mengatur-akses-user.html) Akses user | Login dan proteksi halaman admin | `Auth`, `AuthModel`, `LoginFilter` |

## Instalasi dan Menjalankan

Prasyarat: PHP 8.2+ (`intl`, `mbstring`, `mysqli`), Composer, MySQL atau MariaDB.

```bash
cd Week9/tokobuah
composer install
cp .env.example .env        # sesuaikan user/password database (bawaan: root tanpa password)
mysql -u root -p -e "CREATE DATABASE tokobuah; CREATE DATABASE tokobuah_test;"
php spark migrate
php spark db:seed DatabaseSeeder
php spark serve --port 8001 # http://localhost:8001
```

Alternatif tanpa migrasi: impor `database/tokobuah.sql` ke database `tokobuah`.

**Akun demo:** `admin` (atau `admin@tokobuah.test`) / `admin123`. Hanya untuk lokal.

**Biodata:** nama dan NRP di halaman utama masih berupa isian kosong. Ganti konstanta `BIODATA` di `app/Controllers/Page.php`.

## Rute

| URL | Fungsi |
| --- | --- |
| `/`, `/about`, `/contact` | Halaman publik |
| `/auth/login`, `/auth/logout` | Login dan logout |
| `/admin` | Overview |
| `/admin/products`, `/add`, `/edit/{id}`, `/delete/{id}` | CRUD produk |
| `/admin/setting` | Upload dan hapus avatar |

## Model Data

```mermaid
erDiagram
    PRODUCTS {
        varchar product_id PK
        varchar name
        int price
        varchar image
        text description
    }
    USER {
        varchar id PK
        varchar name
        varchar email UK
        varchar username UK
        varchar password
        varchar avatar
        timestamp created_at
        timestamp last_login
    }
```

## Keamanan dan Perbedaan dengan Tutorial

- Password disimpan sebagai hash; sesi dibuat ulang saat login.
- CSRF aktif; hapus dan logout memakai POST (tutorial memakai tautan GET).
- Semua route `admin/*` dilindungi satu filter, termasuk CRUD produk.
- Upload dibatasi ekstensi, MIME, dan ukuran (1 MB; avatar maks. 1080×1080). Folder upload menolak eksekusi PHP di Apache.
- Upload foto produk belum dibuat di tutorial CRUD; di sini sudah berfungsi.
- Avatar bawaan memakai gambar lokal, bukan Gravatar, agar email tidak dikirim ke layanan luar.
- Menu "Users" pada sidebar tutorial tidak disertakan karena tidak ada materinya.

## Pengujian

```bash
vendor/bin/phpunit --no-coverage   # memakai tokobuah_test
python3 tests/e2e.py               # server harus berjalan di port 8001, database sudah di-seed
```

Hasil (23 Desember 2026, PHP 8.3, MariaDB 10.11):

| Pengujian | Cakupan | Hasil |
| --- | --- | --- |
| PHPUnit | Halaman publik dan admin, proteksi login, login username/email | 4 tes, 21 assertion lulus |
| End-to-end HTTP | Login, CRUD produk, upload foto dan avatar, penolakan berkas, logout | 13 pemeriksaan lulus |
| Responsif | 6 halaman pada lebar 1280 px dan 390 px, Chromium | Tanpa overflow horizontal |

## Dokumentasi Tampilan

| Halaman publik | Login |
| --- | --- |
| ![Beranda](./tokobuah/docs/desktop-home.png) | ![Login](./tokobuah/docs/desktop-login.png) |
| **Daftar produk** | **Tambah produk** |
| ![Produk](./tokobuah/docs/desktop-products.png) | ![Tambah produk](./tokobuah/docs/desktop-add.png) |
| **Upload avatar** | **Mobile** |
| ![Avatar](./tokobuah/docs/desktop-avatar.png) | <img src="./tokobuah/docs/mobile-overview.png" width="200" alt="Overview mobile"> |

## Struktur Folder

```text
tokobuah/
├── app/
│   ├── Config/            # Routes, Filters, Constants (SITE_NAME)
│   ├── Controllers/       # Page, Auth, Admin/{Overview, Products, Setting}
│   ├── Database/          # Migrasi dan seeder
│   ├── Filters/           # LoginFilter
│   ├── Models/            # ProductModel, AuthModel
│   └── Views/             # site/, admin/ (_partials, product), login_form
├── public/                # css, js, assets, upload/
├── database/tokobuah.sql
├── docs/                  # Screenshot
└── tests/
```
