-- Skema dan data contoh database IT Services.
CREATE DATABASE IF NOT EXISTS it_services
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE it_services;

DROP TABLE IF EXISTS alokasi_tim_proyek;
DROP TABLE IF EXISTS proyek_it;
DROP TABLE IF EXISTS karyawan_it;
DROP TABLE IF EXISTS klien;

CREATE TABLE klien (
    id_klien VARCHAR(10) NOT NULL,
    nama_perusahaan VARCHAR(100) NOT NULL,
    nama_kontak VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    no_telepon VARCHAR(20) NOT NULL,
    PRIMARY KEY (id_klien)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE karyawan_it (
    id_karyawan VARCHAR(10) NOT NULL,
    nama_karyawan VARCHAR(100) NOT NULL,
    peran_keahlian VARCHAR(50) NOT NULL,
    status_ketersediaan VARCHAR(20) NOT NULL,
    PRIMARY KEY (id_karyawan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE proyek_it (
    id_proyek VARCHAR(10) NOT NULL,
    id_klien VARCHAR(10) NOT NULL,
    nama_proyek VARCHAR(150) NOT NULL,
    tanggal_mulai DATE NOT NULL,
    target_selesai DATE NOT NULL,
    nilai_kontrak DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    status_proyek VARCHAR(20) NOT NULL,
    PRIMARY KEY (id_proyek),
    CONSTRAINT fk_proyek_klien
        FOREIGN KEY (id_klien) REFERENCES klien (id_klien)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE alokasi_tim_proyek (
    id_alokasi VARCHAR(10) NOT NULL,
    id_proyek VARCHAR(10) NOT NULL,
    id_karyawan VARCHAR(10) NOT NULL,
    peran_di_proyek VARCHAR(50) NOT NULL,
    jam_kerja_per_minggu INT NOT NULL DEFAULT 0,
    PRIMARY KEY (id_alokasi),
    CONSTRAINT fk_alokasi_proyek
        FOREIGN KEY (id_proyek) REFERENCES proyek_it (id_proyek)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_alokasi_karyawan
        FOREIGN KEY (id_karyawan) REFERENCES karyawan_it (id_karyawan)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO klien (id_klien, nama_perusahaan, nama_kontak, email, no_telepon) VALUES
('KLN-001', 'PT Maju Jaya', 'Budi Santoso', 'budi@majujaya.co.id', '021-5550101'),
('KLN-002', 'CV Sinar Digital', 'Rina Wijaya', 'rina@sinardigital.id', '022-5550202'),
('KLN-003', 'Koperasi Sejahtera', 'Ahmad Fauzi', 'ahmad@koperasisejahtera.co.id', '031-5550303'),
('KLN-004', 'PT Global Retail', 'Siti Aminah', 'siti@globalretail.com', '021-5550404');

INSERT INTO karyawan_it (id_karyawan, nama_karyawan, peran_keahlian, status_ketersediaan) VALUES
('EMP-101', 'Andi Pratama', 'Fullstack Developer', 'Aktif'),
('EMP-102', 'Dewi Lestari', 'UI/UX Designer', 'Sibuk'),
('EMP-103', 'Rudi Hartono', 'DevOps Engineer', 'Idle'),
('EMP-104', 'Maya Putri', 'QA Engineer', 'Aktif'),
('EMP-105', 'Fajar Nugroho', 'Project Manager', 'Aktif');

INSERT INTO proyek_it (id_proyek, id_klien, nama_proyek, tanggal_mulai, target_selesai, nilai_kontrak, status_proyek) VALUES
('PRJ-2601', 'KLN-001', 'E-Commerce App', '2026-01-05', '2026-04-30', 185000000.00, 'Development'),
('PRJ-2602', 'KLN-002', 'Company Profile Website', '2026-01-12', '2026-02-28', 45000000.00, 'Testing'),
('PRJ-2603', 'KLN-003', 'Sistem Informasi Koperasi', '2026-02-01', '2026-06-30', 275000000.00, 'Analisis'),
('PRJ-2604', 'KLN-004', 'Cloud Migration', '2026-02-15', '2026-05-15', 320000000.00, 'Development'),
('PRJ-2605', 'KLN-001', 'Mobile App Loyalty', '2026-03-01', '2026-07-31', 210000000.00, 'Analisis');

INSERT INTO alokasi_tim_proyek (id_alokasi, id_proyek, id_karyawan, peran_di_proyek, jam_kerja_per_minggu) VALUES
('ALK-001', 'PRJ-2601', 'EMP-101', 'Lead Developer', 32),
('ALK-002', 'PRJ-2601', 'EMP-102', 'UI/UX Designer', 16),
('ALK-003', 'PRJ-2601', 'EMP-104', 'QA Engineer', 20),
('ALK-004', 'PRJ-2602', 'EMP-105', 'Project Manager', 12),
('ALK-005', 'PRJ-2603', 'EMP-101', 'Backend Developer', 24),
('ALK-006', 'PRJ-2603', 'EMP-103', 'DevOps Engineer', 10),
('ALK-007', 'PRJ-2604', 'EMP-103', 'Cloud Engineer', 30),
('ALK-008', 'PRJ-2605', 'EMP-102', 'Mobile UI Designer', 20),
('ALK-009', 'PRJ-2605', 'EMP-101', 'Fullstack Developer', 28);
