# Week 12: CRUD dan Transaksi – ShopEase

| Nama | NRP | Mata Kuliah | Kelas |
| --- | --- | --- | --- |
| Liem, Alfred Haryanto | 5025241100 | Pemrograman Berbasis Kerangka Kerja | D |

## 1. Deskripsi

**ShopEase** melanjutkan aplikasi dari [Week 10](../Week10/README.md) dan [Week 11](../Week11/README.md). Admin mengelola produk, kategori, dan pengguna. Customer mengisi keranjang, checkout, mengunggah bukti bayar, dan memantau pesanan. Operator memproses pengiriman. Aplikasi menggunakan CodeIgniter 4 dan MySQL/MariaDB, sesuai [PRD](../Week10/PRD_ShopEase_CodeIgniter4.docx).

ShopEase dikerjakan bertahap selama tiga minggu. Setiap minggu melanjutkan kode minggu sebelumnya dengan layout, URL, tabel akun, dan akun demo yang sama.

| Minggu | Topik | Tambahan | Database |
| --- | --- | --- | --- |
| [Week 10](../Week10/README.md) | Routing, Controller, View | Beranda, Tentang, Kontak | Belum ada |
| [Week 11](../Week11/README.md) | Authentication | Daftar, login, logout, role | `users` |
| **Week 12** | CRUD dan transaksi | Katalog, keranjang, checkout, pesanan, panel admin | 12 tabel |

## 2. Fitur

### Pengunjung dan customer

- Melihat produk unggulan dan katalog dari database.
- Mencari produk, memfilter kategori, mengurutkan, dan melihat detail produk aktif.
- Menambah, mengubah, dan menghapus isi keranjang (perlu login customer).
- Menyimpan alamat, checkout, dan mengunggah bukti bayar (JPG, PNG, PDF, maks. 2 MB).
- Melihat riwayat dan status pesanan, membatalkan sebelum membayar, dan mengonfirmasi penerimaan.

### Admin

- CRUD kategori dan produk, termasuk unggah foto (JPG, PNG, WEBP, maks. 2 MB).
- Menerima atau menolak bukti bayar dan mengelola pesanan.
- Mengaktifkan atau menonaktifkan pengguna.
- Melihat dashboard dan laporan penjualan.

### Operator

- Melihat pesanan, mengisi kurir dan nomor resi, serta menyelesaikan pesanan.

## 3. Hak Akses dan Route

| Role | Hak akses |
| --- | --- |
| Pengunjung | Beranda, Tentang, Kontak, katalog, detail produk, daftar, login |
| Customer | Hak umum, akun, keranjang, checkout, pesanan sendiri |
| Operator | Hak umum, akun, pemenuhan pesanan |
| Admin | Hak umum, akun, seluruh halaman `/admin` |

| Method | URL | Fungsi | Akses |
| --- | --- | --- | --- |
| GET | `/`, `/about`, `/contact` | Halaman dari Week 10 | Umum |
| POST | `/contact/send` | Memvalidasi pesan kontak | Umum |
| GET, POST | `/register`, `/login` | Autentikasi dari Week 11 | Belum login |
| POST | `/logout` | Logout | Sudah login |
| GET | `/akun` | Informasi akun | Sudah login |
| GET | `/products`, `/products/{slug}` | Katalog dan detail | Umum |
| GET | `/cart`, `/checkout` | Keranjang dan checkout | Customer |
| POST | `/cart/add`, `/cart/update/{id}`, `/cart/remove/{id}` | Mengubah keranjang | Customer |
| POST | `/addresses`, `/checkout` | Alamat dan membuat pesanan | Customer |
| GET | `/orders`, `/orders/{id}` | Riwayat dan detail | Customer (pemilik) |
| POST | `/orders/{id}/payment`, `/complete`, `/cancel` | Bayar, terima, batal | Customer (pemilik) |
| GET | `/orders/{id}/proof` | Melihat bukti bayar | Pemilik atau admin |
| GET | `/admin/orders`, `/admin/orders/{id}` | Daftar dan rincian pesanan | Admin, operator |
| POST | `/admin/orders/{id}/ship`, `/complete` | Kirim dan selesaikan | Admin, operator |
| GET | `/admin`, `/admin/reports` | Dashboard dan laporan | Admin |
| POST | `/admin/orders/{id}/verify`, `/cancel` | Verifikasi atau batalkan | Admin |
| GET, POST | `/admin/products…`, `/admin/categories…` | CRUD produk dan kategori | Admin |
| GET, POST | `/admin/users…` | Kelola pengguna | Admin |

Auto-routing dinonaktifkan; semua route ada di `app/Config/Routes.php`. Formulir perubahan data memakai POST dengan token CSRF.

## 4. Database dan Data Awal

Migration `CreateUsers` (dari Week 11) membuat tabel akun, lalu `CreateShopEaseTables` membuat tabel toko. Database Week 11 dapat langsung dilanjutkan: jalankan migration dan seeder dari folder Week 12.

### ERD

```mermaid
erDiagram
    users ||--o{ addresses : memiliki
    users ||--o| carts : memiliki
    users ||--o{ orders : membuat
    categories ||--o{ products : berisi
    carts ||--o{ cart_items : berisi
    products ||--o{ cart_items : dipilih
    addresses ||--o{ orders : tujuan
    orders ||--|{ order_items : berisi
    products ||--o{ order_items : snapshot
    orders ||--|| payments : dibayar
    orders ||--o| shipments : dikirim
    orders ||--o{ order_logs : dicatat
```

`DatabaseSeeder` memanggil `UserSeeder` (akun demo) dan `ShopSeeder` (4 kategori dan 13 produk). Enam produk pada Beranda Week 10 termasuk di dalamnya. Data yang sudah ada dilewati.

| Role | Email | Kata sandi |
| --- | --- | --- |
| Admin | `admin@shopease.test` | `Admin123!` |
| Operator | `operator@shopease.test` | `Operator123!` |
| Customer | `customer@shopease.test` | `Customer123!` |

Alternatif tanpa migration: impor `shopease/database/db_shopease.sql`.

## 5. Model, Controller, dan Validasi

| Bagian | Tanggung jawab |
| --- | --- |
| `ProductModel`, `CategoryModel` | Katalog, pencarian, dan pengelolaan |
| `CartModel`, `AddressModel` | Keranjang dan alamat |
| `OrderModel`, `PaymentModel` | Pesanan dan pembayaran |
| `OrderService` | Transaksi checkout, penguncian baris, dan perubahan status |
| `Admin/*Controller` | Dashboard, produk, kategori, pesanan, pengguna |
| `AuthFilter` | Membatasi route berdasarkan role |

## Keputusan Desain

PRD membiarkan beberapa hal terbuka; berikut pilihan yang dipakai.

| Topik | Keputusan |
| --- | --- |
| Pengurangan stok (BR-009/010) | Saat checkout, dalam satu transaksi dengan pembuatan order. Dikembalikan bila dibatalkan. PRD *menyarankan* "saat dikonfirmasi"; di sini konfirmasi = konfirmasi checkout, agar stok tidak terjual dua kali selama menunggu pembayaran. |
| Ongkos kirim | Tetap Rp 15.000 (`app/Config/Shop.php`). |
| Pembatalan | Customer: sebelum mengunggah bukti (atau setelah ditolak). Admin: sebelum dikirim. Pengembalian dana di luar lingkup. |
| Operator | Hanya melihat pesanan, mengirim, dan menyelesaikan. Tidak bisa verifikasi pembayaran atau membuka bukti bayar. |
| Riwayat alamat | Alamat disalin ke `orders.shipping_address` agar pesanan lama tidak berubah. |
| Tabel tambahan | `order_logs` mencatat waktu dan pelaku setiap perubahan status (BR-012). |
| Hapus data | Produk yang pernah dipesan dinonaktifkan; kategori berisi produk tidak bisa dihapus. |

**Keamanan:** kata sandi di-hash; CSRF aktif global; role diperiksa di server; harga dan total dihitung ulang dari database; unggahan dibatasi ukuran, ekstensi, dan MIME serta diberi nama acak; bukti bayar disimpan di `writable/` (di luar `public/`).

### Use Case

```mermaid
flowchart LR
    C([Customer]); A([Admin]); O([Operator])
    C --- U1(Registrasi / login)
    C --- U2(Cari dan lihat produk)
    C --- U3(Kelola keranjang)
    C --- U4(Checkout)
    C --- U5(Unggah bukti bayar)
    C --- U6(Lihat riwayat pesanan)
    A --- U7(Kelola kategori, produk, stok)
    A --- U8(Kelola pengguna)
    A --- U9(Verifikasi pembayaran)
    A --- U10(Dashboard dan laporan)
    A --- U11(Proses pengiriman)
    O --- U11
```

### Activity: Transaksi

```mermaid
flowchart TD
    S([Mulai]) --> A[Tambah ke keranjang] --> B[Checkout]
    B --> C{Stok cukup?}
    C -- tidak --> A
    C -- ya --> D[pending_payment] --> E[Unggah bukti] --> F[waiting_verification]
    F --> G{Disetujui admin?}
    G -- tidak --> D
    G -- ya --> H[processing] --> I[shipped] --> J[completed]
    D -. dibatalkan .-> X[cancelled]
    F -. dibatalkan admin .-> X
    H -. dibatalkan admin .-> X
```

## 6. Cara Menjalankan

Persyaratan:

- PHP 8.2 atau lebih baru dengan ekstensi `intl`, `mbstring`, dan `mysqli`
- Composer
- MySQL atau MariaDB

```bash
cd Week12/shopease
composer install                 # jika folder vendor belum ada
cp .env.example .env             # jika .env belum ada; sesuaikan user/password database
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS db_shopease; CREATE DATABASE IF NOT EXISTS db_shopease_test;"
php spark migrate
php spark db:seed DatabaseSeeder
php spark serve                  # http://localhost:8080
```

`.env.example` memakai user database `shopease` dengan password `shopease`. Pada XAMPP biasanya diganti menjadi `root` tanpa password.

### Pengujian

```bash
vendor/bin/phpunit --no-coverage     # memakai db_shopease_test
python3 tests/e2e.py                 # perlu server berjalan dan database baru di-seed
PHP_CLI_SERVER_WORKERS=4 php spark serve   # terminal lain, untuk uji berikut
python3 tests/race_checkout.py
```

| Pengujian | Hasil (23 Desember 2026) |
| --- | --- |
| PHPUnit | 12 tes, 81 assertion lulus |
| End-to-end HTTP | 0 gagal |
| Submit checkout ganda | 0 pesanan ganda dari 15 percobaan |

Belum diuji di Firefox. Wireframe Figma dan video demo pada PRD belum dibuat.

## 7. Dokumentasi Tampilan

### Beranda dan katalog

![Beranda](documentation/beranda.png)

![Katalog](documentation/katalog.png)

![Detail produk](documentation/detail.png)

![Tentang](documentation/tentang.png)

![Kontak](documentation/kontak.png)

### Keranjang, checkout, dan pengiriman

![Keranjang](documentation/keranjang.png)

![Checkout](documentation/checkout.png)

![Pesanan dibuat](documentation/pesanan-dibuat.png)

![Bukti bayar terkirim](documentation/bukti-terkirim.png)

![Daftar pesanan admin](documentation/kelola-pesanan.png)

![Verifikasi pembayaran](documentation/verifikasi.png)

![Operator mengisi resi](documentation/resi.png)

![Riwayat pesanan](documentation/riwayat.png)

### Panel admin

![Dashboard](documentation/dashboard.png)

![Daftar produk](documentation/produk.png)

![Tambah produk](documentation/tambah-produk.png)

![Daftar kategori](documentation/kategori.png)

![Tambah kategori](documentation/tambah-kategori.png)

![Pengguna](documentation/pengguna.png)

![Laporan penjualan](documentation/laporan.png)

![Akses ditolak](documentation/akses-ditolak.png)

## 8. Struktur Proyek

```text
Week12/
├── README.md
├── documentation/
└── shopease/
    ├── app/
    │   ├── Config/          (Routes.php, Filters.php, Shop.php)
    │   ├── Controllers/     (Week 11 + Product, Cart, Checkout, Order, Admin/)
    │   ├── Database/        (Migrations/, Seeds/)
    │   ├── Filters/         (AuthFilter, GuestFilter)
    │   ├── Libraries/       (OrderService, ShopException)
    │   ├── Models/
    │   └── Views/           (frontend/, auth/, admin/, layouts/)
    ├── database/db_shopease.sql
    ├── public/uploads/products/
    ├── tests/
    ├── .env.example
    ├── composer.json
    └── spark
```
