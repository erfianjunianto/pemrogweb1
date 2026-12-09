-- 1. Buat Database
CREATE DATABASE IF NOT EXISTS db_akademik CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_akademik;

-- 2. Buat Tabel Mahasiswa
CREATE TABLE IF NOT EXISTS mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    prodi VARCHAR(50) NOT NULL,
    jenis_kelamin ENUM('Laki-laki', 'Perempuan') NOT NULL,
    alamat TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Data Awal (Dummy Data)
INSERT INTO mahasiswa (nim, nama, email, prodi, jenis_kelamin, alamat) VALUES
('2023001', 'Budi Santoso', 'budi@ars.ac.id', 'Teknik Informatika', 'Laki-laki', 'Jl. Terusan Jakarta No. 10, Bandung'),
('2023002', 'Siti Aminah', 'siti@ars.ac.id', 'Sistem Informasi', 'Perempuan', 'Jl. Antapani Raya No. 45, Bandung');

CREATE TABLE dosen (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_dosen VARCHAR(100) NOT NULL,
    email_dosen VARCHAR(100) NOT NULL UNIQUE,
    homebase VARCHAR(50) NOT NULL
);

create TABLE mata_kuliah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_mk VARCHAR(100) NOT NULL,
    sks INT NOT NULL
);

create TABLE jadwal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_dosen INT NOT NULL,
    id_mk INT NOT NULL,
    hari VARCHAR(20) NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    FOREIGN KEY (id_dosen) REFERENCES dosen(id),
    FOREIGN KEY (id_mk) REFERENCES mata_kuliah(id)
);

create table jadwal_detail (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_jadwal INT NOT NULL,
    id_mahasiswa INT NOT NULL,
    ruang VARCHAR(20) NOT NULL,
    FOREIGN KEY (id_jadwal) REFERENCES jadwal(id),
    FOREIGN KEY (id_mahasiswa) REFERENCES mahasiswa(id)
);