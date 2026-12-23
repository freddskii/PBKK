# Latihan 9 - Pertemuan 13

| Nama | NRP | Mata Kuliah | Kelas |
| --- | --- | --- | --- |
| Liem, Alfred Haryanto | 5025241100 | Pemrograman Berbasis Kerangka Kerja | D |

## 1. Deskripsi

Latihan ini membuat halaman web pertama dan form registrasi dengan **Laravel 12**, mengikuti dua tutorial id-laravel.com:

1. [Halo Bro: Membuat Halaman Web Pertama dengan Laravel](https://id-laravel.com/post/halo-bro-membuat-halaman-web-pertama-dengan-laravel/)
2. [Membuat Form Registrasi Disertai Validasi](https://id-laravel.com/post/membuat-form-registrasi-disertai-validasi/)

Kedua tutorial ditulis untuk Laravel 4, sehingga kodenya disesuaikan:

| Tutorial (Laravel 4) | Project ini (Laravel 12) |
|---|---|
| `app/routes.php` | `routes/web.php` |
| `View::make()` | `view()` |
| `app/views/*.php` | `resources/views/*.blade.php` |
| `Input::get()` dan `Validator::make()` | `$request->validate()` |
| `Hash::make()` | Cast `hashed` pada model `User` |
| `Form::old()` | `old()` |
| MySQL dengan `CREATE TABLE` | SQLite dengan migration |
| Kube CSS | CSS sendiri di `public/css/register.css` |

Berbeda dengan tutorial, input password tidak diisi ulang setelah validasi gagal, dan form dilindungi `@csrf`.

## 2. Lingkungan dan Persiapan

| Komponen | Versi |
|---|---|
| PHP | 8.3.37 |
| Composer | 2.11.3 |
| Laravel Framework | 12.78.0 |

PHP memerlukan driver SQLite. Di Ubuntu/WSL:

```bash
sudo apt install php8.3-sqlite3
```

Lalu, dari folder `laravel`:

```bash
composer install
[ -f .env ] || { cp .env.example .env && php artisan key:generate; }
php artisan migrate
```

## 3. Menjalankan Aplikasi

```bash
php artisan serve
```

Buka `http://127.0.0.1:8000`. Hentikan server dengan `Ctrl + C`.

![Halaman Hello World](laravel/documentation/result.png)

## 4. Route

| Method | URL | Ditangani oleh | Hasil |
|---|---|---|---|
| GET | `/` | closure | Hello, World! |
| GET | `/halo` | closure | Halo, bro |
| GET | `/halo-juga` | `SiteController@haloJuga` | View `site/halo_juga` |
| GET | `/register` | `RegisterController@create` | Form registrasi |
| POST | `/register` | `RegisterController@store` | Validasi dan simpan user |

## 5. Validasi Registrasi

| Field | Aturan |
|---|---|
| `email` | wajib, format email, maksimal 255 karakter, belum terdaftar |
| `password` | wajib, minimal 6 karakter |
| `password_confirmation` | wajib, sama dengan `password` |

Jika validasi gagal, form tampil kembali dengan pesan error per field. Jika berhasil, user disimpan dan muncul pesan sukses. Aplikasi tidak benar-benar mengirim email aktivasi, walaupun pesan sukses dari tutorial menyebutnya.

## 6. Langkah Pembuatan

### Halaman pertama (tutorial 1)

Route paling sederhana langsung mengembalikan teks dari closure di `routes/web.php`:

```php
Route::get('/halo', function () {
    return 'Halo, bro';
});
```

![Halaman /halo](laravel/documentation/halo.png)

Route berikutnya diteruskan ke controller, lalu controller menampilkan view `resources/views/site/halo_juga.blade.php`. Tanda titik pada `site.halo_juga` berarti pemisah folder.

```php
// routes/web.php
Route::get('/halo-juga', [SiteController::class, 'haloJuga']);

// app/Http/Controllers/SiteController.php
public function haloJuga(): View
{
    return view('site.halo_juga');
}
```

![Halaman /halo-juga](laravel/documentation/halo-juga.png)

### Form registrasi (tutorial 2)

**1. Route.** `GET` menampilkan form, `POST` memproses data yang dikirim.

```php
Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);
```

**2. View.** `resources/views/register.blade.php` berisi tiga input. `@csrf` menambahkan token keamanan, `old('email')` mengisi ulang email, dan `@error` menampilkan pesan per field.

![Form registrasi](laravel/documentation/register.png)

**3. Database.** Tabel `users` dibuat dengan `php artisan migrate`. Kolom `name` dibuat nullable karena form tidak memintanya.

**4. Validasi dan simpan.** `RegisterController@store` memvalidasi request. Data hanya disimpan jika semua aturan pada bagian 5 terpenuhi.

```php
$data = $request->validate([
    'email' => 'required|email|max:255|unique:users,email',
    'password' => 'required|min:6',
    'password_confirmation' => 'required|same:password',
]);

User::create([
    'email' => $data['email'],
    'password' => $data['password'], // di-hash oleh cast 'hashed'
]);
```

### Hasil pengujian form

Email tidak valid, password terlalu pendek, dan konfirmasi berbeda:

![Pesan error validasi](laravel/documentation/register-error.png)

Data valid berhasil disimpan:

![Pesan sukses](laravel/documentation/register-success.png)

Email yang sama didaftarkan lagi:

![Email sudah terdaftar](laravel/documentation/register-duplicate.png)

## 7. Alur Request

```text
Browser -- POST /register --> routes/web.php --> RegisterController@store
                                                  |-- gagal    --> redirect ke form + error
                                                  `-- berhasil --> tabel users --> redirect + pesan sukses
```

## 8. Pengujian

```bash
php artisan test
```

## 9. Struktur File Latihan

```text
app/Http/Controllers/SiteController.php
app/Http/Controllers/RegisterController.php
documentation/                                                 # tangkapan layar
database/migrations/0001_01_01_000000_create_users_table.php   # kolom name dibuat nullable
public/css/register.css
resources/views/register.blade.php
resources/views/site/halo_juga.blade.php
routes/web.php
tests/Feature/ExampleTest.php
tests/Feature/RegisterTest.php
```

## 10. Troubleshooting

| Masalah | Solusi |
|---|---|
| `could not find driver` | Pasang `php8.3-sqlite3`, lalu jalankan `php artisan migrate`. |
| `No application encryption key has been specified.` | Jalankan `php artisan key:generate`. |
| `419 Page Expired` saat submit | Muat ulang halaman form, lalu kirim lagi. |
| Port 8000 sedang digunakan | `php artisan serve --port=8080` |
