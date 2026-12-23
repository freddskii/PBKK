# Week 10: Routing, Controller, dan View – ShopEase

| Nama | NRP | Mata Kuliah | Kelas |
| --- | --- | --- | --- |
| Liem, Alfred Haryanto | 5025241100 | Pemrograman Berbasis Kerangka Kerja | D |

## 1. Deskripsi

**ShopEase** adalah toko online untuk membantu pengunjung menemukan barang kebutuhan sehari-hari. Latihan ini menerapkan **Routing, Controller, dan View** pada CodeIgniter 4 melalui tiga halaman: Beranda, Tentang, dan Kontak.

Kategori dan enam produk contoh disiapkan langsung di controller. Tahap ini belum memakai database.

| Halaman | URL | Isi |
| --- | --- | --- |
| Beranda | `/` | Hero, kategori, dan enam produk pilihan |
| Tentang | `/about` | Cerita dan nilai ShopEase |
| Kontak | `/contact` | Informasi kontak dan formulir pesan |

ShopEase dikerjakan bertahap selama tiga minggu. Setiap minggu melanjutkan kode minggu sebelumnya dengan layout, URL, tabel akun, dan akun demo yang sama.

| Minggu | Topik | Tambahan | Database |
| --- | --- | --- | --- |
| **Week 10** | Routing, Controller, View | Beranda, Tentang, Kontak | Belum ada |
| [Week 11](../Week11/README.md) | Authentication | Daftar, login, logout, role | `users` |
| [Week 12](../Week12/README.md) | CRUD dan transaksi | Katalog, keranjang, checkout, pesanan, panel admin | 12 tabel |

## 2. Alur MVC

Routing memilih controller berdasarkan URL. Controller menyiapkan data atau memvalidasi input, lalu view menyusun HTML yang ditampilkan kepada pengguna.

```text
Browser → Routes.php → Controller → View → HTML
```

Contoh: saat pengguna membuka `/about`, CodeIgniter mencocokkan route `about`, menjalankan `AboutController::index()`, lalu menampilkan `app/Views/frontend/about.php` di dalam layout utama.

## 3. Lingkungan dan Persiapan

- PHP 8.2 atau lebih baru (diuji dengan PHP 8.3), dengan ekstensi `intl` dan `mbstring`
- Composer
- CodeIgniter 4.7

Jika folder `vendor` belum tersedia, jalankan `composer install` di folder `Week10/shopease`.

## 4. Routing

Auto-routing dinonaktifkan agar setiap URL dan method HTTP didaftarkan secara eksplisit.

| Method | URL | Nama route | Controller dan method |
| --- | --- | --- | --- |
| GET | `/` | `home` | `HomeController::index` |
| GET | `/about` | `about` | `AboutController::index` |
| GET | `/contact` | `contact` | `ContactController::index` |
| POST | `/contact/send` | `contact.send` | `ContactController::send` |

```php
$routes->setAutoRoute(false);

$routes->get('/', 'HomeController::index', ['as' => 'home']);
$routes->get('about', 'AboutController::index', ['as' => 'about']);
$routes->get('contact', 'ContactController::index', ['as' => 'contact']);
$routes->post('contact/send', 'ContactController::send', ['as' => 'contact.send']);
```

## 5. Controller dan View

| Controller | Method | View | Tanggung jawab |
| --- | --- | --- | --- |
| `HomeController` | `index()` | `frontend/home.php` | Mengirim kategori dan enam produk contoh |
| `AboutController` | `index()` | `frontend/about.php` | Menampilkan cerita dan nilai ShopEase |
| `ContactController` | `index()` | `frontend/contact.php` | Menampilkan formulir kontak |
| `ContactController` | `send()` | Redirect ke Kontak | Memvalidasi formulir dan menampilkan hasilnya |

Semua halaman memakai `layouts/main.php` yang menyediakan navbar, pesan status, dan footer. Data yang ditampilkan di-escape dengan `esc()`. Produk belum memiliki foto, sehingga memakai gambar pengganti `public/assets/no-image.svg`. Harga ditampilkan dalam Rupiah.

## 6. Formulir Kontak

Formulir mengirim data dengan POST ke `/contact/send`. Filter CSRF aktif secara global dan token dibuat otomatis oleh `form_open()`.

Controller memvalidasi nama (3–100 karakter), email, dan pesan (10–2.000 karakter). Jika gagal, pengguna kembali dengan daftar kesalahan dan isian sebelumnya. Jika berhasil, muncul pesan konfirmasi. Pesan belum disimpan.

## 7. Desain Antarmuka

Tampilan memakai **Bootstrap 5** (CDN, sehingga perlu koneksi internet) dan responsif untuk desktop maupun ponsel. Ketiga minggu memakai layout yang sama di `app/Views/layouts/main.php`.

| Elemen | Warna Bootstrap |
| --- | --- |
| Navbar dan footer | `dark` |
| Latar halaman | `light` |
| Panel utama, harga, dan tombol daftar | `success` |

## 8. Menjalankan Aplikasi

```bash
cd Week10/shopease
cp .env.example .env      # jika .env belum ada
php spark serve
```

Buka `http://localhost:8080`. Daftar route dapat dilihat dengan `php spark routes`.

## 9. Dokumentasi Tampilan

### Beranda

![Beranda](documentation/beranda.png)

![Beranda di layar ponsel](documentation/mobile.png)

### Tentang

![Halaman Tentang](documentation/tentang.png)

### Kontak

![Halaman Kontak](documentation/kontak.png)

![Validasi formulir kontak](documentation/kontak-error.png)

![Formulir terisi](documentation/kontak-isi.png)

![Pesan berhasil](documentation/kontak-sukses.png)

## 10. Struktur Proyek

```text
Week10/
├── README.md
├── documentation/
└── shopease/
    ├── app/
    │   ├── Config/          (Routes.php, Filters.php)
    │   ├── Controllers/     (HomeController, AboutController, ContactController)
    │   ├── Helpers/shop_helper.php
    │   └── Views/
    │       ├── frontend/    (home, about, contact, _card)
    │       └── layouts/main.php
    ├── public/assets/no-image.svg
    ├── .env.example
    ├── composer.json
    └── spark
```

Spesifikasi produk lengkap ada di [PRD_ShopEase_CodeIgniter4.docx](PRD_ShopEase_CodeIgniter4.docx).
