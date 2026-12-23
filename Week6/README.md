# Laporan Hands-On Lab 1 & 2 — Student Registration dengan WPF + ADO.NET + SQL Server

## 1. Tujuan

- **Lab 1:** membuat database `StudentRegistrationDB` di SQL Server dengan tabel `Programs` dan `Students` yang berelasi 1:N, lalu mengujinya dengan query SQL.
- **Lab 2:** membuat aplikasi desktop WPF (C#) yang terhubung ke database tersebut menggunakan ADO.NET dan menampilkan data mahasiswa pada `DataGrid`.

## 2. Arsitektur

```
MainWindow (WPF UI)
   ↓
StudentRepository (Data Access)
   ↓
ADO.NET: SqlConnection → SqlCommand → SqlDataReader
   ↓
SQL Server (LocalDB) → StudentRegistrationDB
                        ├── Programs (1)
                        └── Students (N)
```

SQL Server yang digunakan adalah **SQL Server LocalDB** bawaan Visual Studio (`(localdb)\MSSQLLocalDB`), diakses melalui **SQL Server Object Explorer**.

## 3. Struktur Project

```
Week6
├── README.md
├── implementation plan.md
├── sql
│   └── StudentRegistrationDB.sql
└── StudentRegistration
    ├── Models
    │   ├── Student.cs
    │   └── Program.cs
    ├── Repositories
    │   └── StudentRepository.cs
    ├── MainWindow.xaml / .xaml.cs
    ├── App.xaml / .xaml.cs
    └── StudentRegistration.csproj
```

## 4. Implementasi Lab 1 — Database

Seluruh script ada di `sql/StudentRegistrationDB.sql`.

| Tabel | Kolom penting | Constraint |
|-------|---------------|------------|
| `Programs` | ProgramId, ProgramCode, ProgramName, IsActive, CreatedAt | PK `ProgramId`, UNIQUE `ProgramCode` |
| `Students` | StudentId, NIM, Name, ProgramId, BirthDate, Address, PhoneNumber, CreatedAt, UpdatedAt | PK `StudentId`, UNIQUE `NIM`, FK `ProgramId` → `Programs` |

Data awal: 5 program studi (TI, SI, MNJ, TE, DKV) dan 5 mahasiswa. Pada mini assignment ditambahkan 3 mahasiswa baru (TI, SI, TE).

Query yang dijalankan: `SELECT`, `INNER JOIN`, `WHERE` (program TI), `COUNT(*)`, dan `LEFT JOIN ... GROUP BY` (jumlah mahasiswa per program).

### Pengujian constraint

| Pengujian | Hasil yang diharapkan |
|-----------|-----------------------|
| Insert mahasiswa dengan `ProgramId = 99` | Ditolak: `Msg 547` (FOREIGN KEY `FK_Students_Programs`) |
| Insert mahasiswa dengan NIM `20231001` yang sudah ada | Ditolak: `Msg 2627` (UNIQUE `UQ_Students_NIM`) |

Kedua error di atas adalah hasil yang benar karena membuktikan integritas data dijaga oleh database.

## 5. Implementasi Lab 2 — Aplikasi WPF

| File | Tanggung jawab |
|------|----------------|
| `Models/Student.cs` | Model data mahasiswa (`ProgramName` untuk hasil JOIN) |
| `Models/Program.cs` | Model program studi |
| `Repositories/StudentRepository.cs` | Akses data: `GetAll()` dan `GetTotalStudents()` |
| `MainWindow.xaml` | Tampilan: judul, tombol Refresh, label total, DataGrid |
| `MainWindow.xaml.cs` | Memanggil repository, mengisi `ItemsSource`, menangani error dan event Refresh |

### Alur data

1. `MainWindow` membuat `StudentRepository`.
2. `GetAll()` membuka `SqlConnection` dan menjalankan `SqlCommand` berisi query `INNER JOIN Programs`.
3. `SqlDataReader` membaca baris hasil dan memetakannya menjadi objek `Student` (kolom NULL ditangani dengan `IsDBNull`).
4. Objek dikumpulkan dalam `List<Student>` lalu dijadikan `ItemsSource` pada `DataGrid`.
5. Jika koneksi gagal, `try-catch` menampilkan `MessageBox` "Database Error".

### Mini challenge

| Challenge | Implementasi |
|-----------|--------------|
| 1. Kolom Address | Kolom "Alamat" pada DataGrid |
| 2. Kolom CreatedAt | Kolom "Dibuat" pada DataGrid |
| 3. Total mahasiswa | `GetTotalStudents()` dengan `SELECT COUNT(*) FROM Students` via `ExecuteScalar()`, ditampilkan pada label "Total Mahasiswa: N" |

## 6. Cara Menjalankan

**Database (Visual Studio):**
1. Buka **View → SQL Server Object Explorer**, lalu hubungkan ke `(localdb)\MSSQLLocalDB`.
2. Klik kanan server → **New Query**, buka isi `sql/StudentRegistrationDB.sql`.
3. Jalankan per bagian (**Ctrl+Shift+E**), mulai dari `CREATE DATABASE`.

**Aplikasi:**
1. Buka `StudentRegistration/StudentRegistration.csproj` di Visual Studio.
2. Tekan **F5**. Package `Microsoft.Data.SqlClient` akan di-restore otomatis.
3. Klik **Refresh** untuk memuat ulang data dari database.

Jika memakai SQL Server Express, ubah `Server=` pada `StudentRepository.cs` menjadi `.\SQLEXPRESS`.

## 7. Hasil Pengujian

> Tambahkan screenshot ke folder `img/` lalu sesuaikan nama file.

1. SQL Server berhasil terkoneksi
![img_alt](./img/koneksi.png)

2. Database `StudentRegistrationDB`
![img_alt](./img/database.png)

3. Tabel `Programs`
![img_alt](./img/programs.png)

4. Tabel `Students`
![img_alt](./img/students.png)

5. Hasil JOIN
![img_alt](./img/join.png)

6. Pengujian FOREIGN KEY (error Msg 547)
![img_alt](./img/test_fk.png)

7. Pengujian UNIQUE NIM (error Msg 2627)
![img_alt](./img/test_unique.png)

8. Aplikasi WPF menampilkan data di DataGrid
![img_alt](./img/app.png)

## 8. Kesimpulan

Database `StudentRegistrationDB` dengan relasi 1:N antara `Programs` dan `Students` berhasil dirancang dan diuji, termasuk penolakan data yang melanggar FOREIGN KEY dan UNIQUE. Aplikasi WPF menerapkan alur **SQL Server → ADO.NET → Repository → List\<Student\> → DataGrid**, dengan akses data dipisahkan dari tampilan melalui `StudentRepository`. Aplikasi ini menjadi dasar untuk lab berikutnya (CRUD, MVVM).
