# Laporan Student Registration App dengan WPF

## 1. Tujuan

Membuat aplikasi desktop sederhana untuk pendaftaran mahasiswa menggunakan WPF, sesuai dengan panduan pada `implementation plan.md`. Aplikasi ini melatih penggunaan XAML, kontrol dasar, event Click, dan penghubungan UI dengan kode C#.

## 2. Struktur Project

```
StudentRegistrationApp
├── StudentRegistrationApp.csproj
├── App.xaml / App.xaml.cs          -> konfigurasi aplikasi
└── MainWindow.xaml / .xaml.cs      -> desain UI dan logic window
```

## 3. Implementasi

### Tampilan (MainWindow.xaml)
Layar dibagi menjadi dua kolom dengan `Grid`:

- **Kiri (Form):** `TextBox` (NIM, Nama), `ComboBox` (Program Studi), `RadioButton` (Jenis Kelamin), `Button` (Simpan, Reset).
- **Kanan (Data):** `ListBox` untuk menampilkan data mahasiswa dan `Button` Hapus.

### Logic (MainWindow.xaml.cs)

| Event | Fungsi |
|-------|--------|
| `BtnSimpan_Click` | Memvalidasi input, lalu menambahkan data ke `ListBox` dan menampilkan pesan berhasil |
| `BtnReset_Click` | Mengosongkan semua field dan memfokuskan kursor ke NIM |
| `BtnHapus_Click` | Menghapus item yang dipilih di `ListBox` |

### Validasi
Tombol Simpan akan menolak input jika:
1. NIM kosong
2. Nama kosong
3. Program studi belum dipilih
4. Jenis kelamin belum dipilih

### Operasi CRUD yang tersedia
- **Create:** tombol Simpan
- **Read:** `ListBox` data mahasiswa
- **Delete:** tombol Hapus

## 4. Skenario Pengujian
1. Tampilan Default
![img_alt](./img/default.png)

2. NIM Kosong
![img_alt](./img/NoNIM.png)

3. Nama Kosong
![img_alt](./img/NoNama.png)

4. Prodi Kosong
![img_alt](./img/NoProgramStudi.png)

5. Gender Kosong
![img_alt](./img/NoJenisKelamin.png)

6. Input Data
![img_alt](./img/TambahData.png)

7. Reset
![img_alt](./img/Reset_TampilData.png)

8. Hapus Data
![img_alt](./img/HapusData.png)

## 5. Cara Menjalankan

1. Buka directory `StudentRegistrationApp` di powershell  
2. Jalankan `dotnet run`

## 6. Kesimpulan

Aplikasi berhasil mengimplementasikan alur **Design UI → XAML → Event → C# → Validation → CRUD** pada tingkat dasar, dan siap dikembangkan ke fitur lanjutan maupun tema tugas lain.
