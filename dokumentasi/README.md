<!-- Petunjuk dokumentasi demo aplikasi. -->
# Dokumentasi Demo Aplikasi

Folder ini digunakan untuk menyimpan **screen recording** demo aplikasi IT Services (TP10 DPBO 2025/2026).

## File yang Perlu Ditambahkan

Letakkan file rekaman layar di folder ini, misalnya:

```text
dokumentasi/
└── demo-it-services.mp4
```

## Skenario yang Disarankan Direkam

1. **Persiapan**
   - Tampilkan struktur folder project (`config/`, `Models/`, `ViewModels/`, `Views/`, `index.php`).
   - Tampilkan file `Views/*.html` untuk membuktikan tidak ada tag `<?php ... ?>` dan hanya berisi placeholder `{{...}}`.

2. **Dashboard**
   - Buka `http://localhost/TP10DPBO2526C2/project/`.
   - Tunjukkan kartu ringkasan jumlah klien, karyawan, proyek, dan alokasi.

3. **CRUD Klien**
   - Tambah klien baru.
   - Edit data klien.
   - Coba hapus klien yang masih memiliki proyek (tunjukkan pesan error relasi).
   - Hapus klien yang tidak memiliki proyek.

4. **CRUD Karyawan IT**
   - Tambah karyawan baru.
   - Edit status ketersediaan.
   - Hapus karyawan yang tidak teralokasi.
   - Tunjukkan pesan error saat menghapus karyawan yang masih dialokasikan.

5. **CRUD Proyek IT**
   - Tambah proyek dan pilih klien dari dropdown (relasi FK).
   - Edit nilai kontrak dan status proyek.
   - Hapus proyek (alokasi tim terkait ikut terhapus karena cascade).

6. **CRUD Alokasi Tim Proyek**
   - Tambah alokasi dengan memilih proyek dan karyawan dari dropdown.
   - Edit peran dan jam kerja per minggu.
   - Hapus data alokasi.

7. **Bukti Data Binding**
   - Buka source code `ViewModels/BaseViewModel.php`.
   - Tunjukkan penggunaan `file_get_contents()`, `str_replace()`, dan `htmlspecialchars()`.
   - Tunjukkan contoh template `Views/klien_index.html` yang hanya berisi HTML dan `{{rows}}`.

## Catatan

Rekaman tidak disertakan di repository ini. Silakan tambahkan file video hasil screen recording ke folder ini sebelum dikumpulkan.
