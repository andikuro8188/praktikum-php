CREATE DATABASE IF NOT EXISTS db_praktikum;

USE db_praktikum;

CREATE TABLE matakuliah (
    kode_mk VARCHAR(10) PRIMARY KEY,
    nama_mk VARCHAR(100) NOT NULL,
    sks INT NOT NULL,
    semester INT NOT NULL,
    jenis ENUM('Wajib', 'Pilihan') NOT NULL,
    dosen_pengampu VARCHAR(50) NOT NULL
);

INSERT INTO matakuliah
(kode_mk, nama_mk, sks, semester, jenis, dosen_pengampu)
VALUES
('IF101', 'Algoritma dan Pemrograman', 3, 1, 'Wajib', 'Rina Puspitasari'),
('IF102', 'Matematika Diskrit', 3, 1, 'Wajib', 'Budi Hartono'),
('IF103', 'Pengantar Teknologi Informasi', 2, 1, 'Pilihan', 'Dewi Anggraini'),
('IF201', 'Struktur Data', 3, 2, 'Wajib', 'Rina Puspitasari'),
('IF202', 'Basis Data', 3, 2, 'Wajib', 'Agus Setiawan'),
('IF203', 'Sistem Digital', 2, 2, 'Pilihan', 'Dewi Anggraini'),
('IF301', 'Pemrograman Web', 3, 3, 'Wajib', 'Agus Setiawan'),
('IF302', 'Jaringan Komputer', 3, 3, 'Wajib', 'Budi Hartono');

