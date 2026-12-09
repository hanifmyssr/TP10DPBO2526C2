<!-- Dokumentasi proyek TP10 DPBO 2025/2026. -->
# TP10 DPBO 2025/2026 - Aplikasi IT Services (PHP Native MVVM)

Aplikasi web sederhana bertema **IT Services** untuk mengelola data klien, karyawan IT, proyek, dan alokasi tim proyek. Dibangun dengan **PHP Native** menggunakan arsitektur **MVVM (Model-View-ViewModel)** dan **Pure HTML View** (template `.html` tanpa tag PHP).

## Tema

Nusantara IT Services adalah perusahaan fiktif yang bergerak di bidang pembuatan software, agensi web, dan integrasi sistem. Aplikasi ini mencatat operasional bisnis mulai dari data klien, tim teknis, kontrak proyek, hingga penugasan anggota tim ke setiap proyek.

## Fitur

- CRUD lengkap untuk 4 tabel: Klien, Karyawan IT, Proyek IT, dan Alokasi Tim Proyek.
- Relasi Primary Key - Foreign Key antar tabel.
- Pemisahan kode menjadi `config/`, `Models/`, `ViewModels/`, `Views/`, dan `index.php`.
- Data binding menggunakan template HTML murni (`Views/*.html`) dengan placeholder `{{...}}`.
- Binding dilakukan oleh ViewModel melalui `file_get_contents()` dan `str_replace()`.
- Seluruh output di-escape menggunakan `htmlspecialchars()` untuk mencegah XSS.
- Validasi form dasar dan penanganan error relasi (misalnya klien yang masih memiliki proyek tidak bisa dihapus).
- Dashboard ringkasan jumlah data.

## Struktur Folder

```text
TP10DPBO2526C2/
├── project/
│   ├── config/
│   │   ├── config.php          # Konfigurasi koneksi database
│   │   └── Database.php        # Class koneksi PDO
│   ├── database/
│   │   └── it_services.sql     # Skema + data contoh
│   ├── Models/
│   │   ├── Klien.php
│   │   ├── KaryawanIT.php
│   │   ├── ProyekIT.php
│   │   └── AlokasiTimProyek.php
│   ├── ViewModels/
│   │   ├── BaseViewModel.php
│   │   ├── DashboardViewModel.php
│   │   ├── KlienViewModel.php
│   │   ├── KaryawanViewModel.php
│   │   ├── ProyekViewModel.php
│   │   └── AlokasiViewModel.php
│   ├── Views/
│   │   ├── layout.html
│   │   ├── dashboard.html
│   │   ├── klien_*.html
│   │   ├── karyawan_*.html
│   │   ├── proyek_*.html
│   │   └── alokasi_*.html
│   └── index.php               # Front controller / routing
├── dokumentasi/
│   └── README.md               # Petunjuk screen recording
└── README.md
```

## Skema Database

Database: `it_services` (MySQL/MariaDB).

### 1. `klien`

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id_klien` (PK) | VARCHAR(10) | Kode unik klien, contoh `KLN-001` |
| `nama_perusahaan` | VARCHAR(100) | Nama perusahaan/instansi |
| `nama_kontak` | VARCHAR(100) | Contact person |
| `email` | VARCHAR(100) | Email korespondensi |
| `no_telepon` | VARCHAR(20) | Nomor telepon aktif |

### 2. `karyawan_it`

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id_karyawan` (PK) | VARCHAR(10) | Kode unik karyawan, contoh `EMP-101` |
| `nama_karyawan` | VARCHAR(100) | Nama lengkap anggota tim |
| `peran_keahlian` | VARCHAR(50) | Spesialisasi, contoh Fullstack Dev |
| `status_ketersediaan` | VARCHAR(20) | Aktif / Sibuk / Idle |

### 3. `proyek_it`

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id_proyek` (PK) | VARCHAR(10) | Kode unik proyek, contoh `PRJ-2601` |
| `id_klien` (FK) | VARCHAR(10) | Relasi ke `klien.id_klien` |
| `nama_proyek` | VARCHAR(150) | Nama proyek |
| `tanggal_mulai` | DATE | Tanggal mulai kontrak |
| `target_selesai` | DATE | Tenggat penyerahan |
| `nilai_kontrak` | DECIMAL(15,2) | Nilai biaya proyek |
| `status_proyek` | VARCHAR(20) | Analisis / Development / Testing / Live |

### 4. `alokasi_tim_proyek`

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id_alokasi` (PK) | VARCHAR(10) | Kode unik penugasan |
| `id_proyek` (FK) | VARCHAR(10) | Relasi ke `proyek_it.id_proyek` |
| `id_karyawan` (FK) | VARCHAR(10) | Relasi ke `karyawan_it.id_karyawan` |
| `peran_di_proyek` | VARCHAR(50) | Posisi spesifik di proyek |
| `jam_kerja_per_minggu` | INT | Beban jam kerja per minggu |

### Relasi

- `klien` **1 - N** `proyek_it` melalui `proyek_it.id_klien`.
- `proyek_it` **1 - N** `alokasi_tim_proyek` melalui `alokasi_tim_proyek.id_proyek`.
- `karyawan_it` **1 - N** `alokasi_tim_proyek` melalui `alokasi_tim_proyek.id_karyawan`.
- `proyek_it` dan `karyawan_it` membentuk relasi **many-to-many** melalui tabel penghubung `alokasi_tim_proyek`.

## Konsep MVVM yang Digunakan

1. **Model** (`Models/`) hanya berisi query database (CRUD) menggunakan PDO prepared statement.
2. **ViewModel** (`ViewModels/`) mengatur logika halaman, validasi, mengambil data dari Model, lalu melakukan binding ke template.
3. **View** (`Views/`) berupa file `.html` murni tanpa tag `<?php ... ?>`, hanya berisi placeholder `{{nama_placeholder}}`.
4. **index.php** bertindak sebagai front controller yang memilih ViewModel berdasarkan parameter `page`.

Contoh proses binding pada `BaseViewModel`:

```php
$html = file_get_contents($path);
$html = str_replace('{{title}}', $this->e($title), $html);
```

Semua nilai yang dikirim ke View di-escape melalui:

```php
htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
```

## Cara Menjalankan

1. Pastikan XAMPP/Laragon aktif dengan modul **Apache** dan **MySQL**.
2. Salin folder project ke direktori web (misalnya `C:\laragon\www\TP10DPBO2526C2`).
3. Impor database:
   - Buka phpMyAdmin, atau
   - Jalankan melalui terminal:
     ```bash
     mysql -u root -p < project/database/it_services.sql
     ```
   File SQL sudah membuat database `it_services` beserta data contoh.
4. Sesuaikan koneksi di `project/config/config.php` jika username/password MySQL berbeda. Default:
   ```php
   'host' => '127.0.0.1',
   'database' => 'it_services',
   'username' => 'root',
   'password' => '',
   ```
5. Buka browser:
   ```text
   http://localhost/TP10DPBO2526C2/project/
   ```

## Halaman Aplikasi

| Halaman | URL | Aksi |
| --- | --- | --- |
| Dashboard | `index.php` | Ringkasan jumlah data |
| Klien | `index.php?page=klien` | List, tambah, edit, hapus |
| Karyawan IT | `index.php?page=karyawan` | List, tambah, edit, hapus |
| Proyek IT | `index.php?page=proyek` | List, tambah, edit, hapus |
| Alokasi Tim | `index.php?page=alokasi` | List, tambah, edit, hapus |

## Dokumentasi

Rekaman layar (screen recording) demo aplikasi disimpan di folder `dokumentasi/`. Lihat `dokumentasi/README.md` untuk daftar skenario yang perlu direkam.

## Catatan Keamanan

- Seluruh query menggunakan PDO prepared statement untuk mencegah SQL Injection.
- Seluruh output ke View di-escape dengan `htmlspecialchars()` untuk mencegah XSS.
- Foreign key menggunakan `ON DELETE RESTRICT` pada relasi klien-proyek dan karyawan-alokasi, serta `ON DELETE CASCADE` pada relasi proyek-alokasi.
