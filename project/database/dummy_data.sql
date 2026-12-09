-- Data dummy tambahan untuk pengujian CRUD dan relasi.
-- Jalankan setelah it_services.sql diimpor.
USE it_services;

-- Klien:
-- KLN-005 dan KLN-007 memiliki proyek, jadi harus gagal dihapus (RESTRICT).
-- KLN-006 tidak memiliki proyek, jadi aman diuji hapus.
INSERT IGNORE INTO klien (id_klien, nama_perusahaan, nama_kontak, email, no_telepon) VALUES
('KLN-005', 'CV Karya Mandiri', 'Dian Saputra', 'dian@karyamandiri.id', '021-5550505'),
('KLN-006', 'PT Nusantara Data', 'Rizky Maulana', 'rizky@nusantaradata.co.id', '021-5550606'),
('KLN-007', 'PT Sentosa Abadi', 'Wulan Sari', 'wulan@sentosaabadi.co.id', '031-5550707');

-- Karyawan:
-- EMP-106 dan EMP-107 belum dialokasikan, jadi aman diuji hapus.
-- EMP-108 dialokasikan ke proyek, jadi harus gagal dihapus (RESTRICT).
INSERT IGNORE INTO karyawan_it (id_karyawan, nama_karyawan, peran_keahlian, status_ketersediaan) VALUES
('EMP-106', 'Bagas Setiawan', 'Backend Developer', 'Idle'),
('EMP-107', 'Nadia Permata', 'Business Analyst', 'Aktif'),
('EMP-108', 'Yoga Prasetyo', 'Mobile Developer', 'Sibuk');

-- Proyek:
-- PRJ-2606 dan PRJ-2607 belum punya alokasi, jadi aman diuji hapus.
-- PRJ-2608 punya alokasi, jadi cocok untuk uji hapus proyek + cascade.
INSERT IGNORE INTO proyek_it (id_proyek, id_klien, nama_proyek, tanggal_mulai, target_selesai, nilai_kontrak, status_proyek) VALUES
('PRJ-2606', 'KLN-005', 'Website Company Profile', '2026-04-01', '2026-06-30', 35000000.00, 'Analisis'),
('PRJ-2607', 'KLN-005', 'Aplikasi Inventory', '2026-04-10', '2026-08-31', 95000000.00, 'Development'),
('PRJ-2608', 'KLN-007', 'Sistem ERP Terintegrasi', '2026-05-01', '2026-12-31', 450000000.00, 'Testing');

-- Alokasi tim untuk pengujian edit, hapus, dan relasi many-to-many.
INSERT IGNORE INTO alokasi_tim_proyek (id_alokasi, id_proyek, id_karyawan, peran_di_proyek, jam_kerja_per_minggu) VALUES
('ALK-010', 'PRJ-2608', 'EMP-101', 'Lead Backend Developer', 30),
('ALK-011', 'PRJ-2608', 'EMP-102', 'UI/UX Designer', 18),
('ALK-012', 'PRJ-2608', 'EMP-108', 'Mobile Developer', 24);
