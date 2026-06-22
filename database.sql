CREATE DATABASE IF NOT EXISTS db_sipanda_paud;
USE db_sipanda_paud;

CREATE TABLE IF NOT EXISTS tb_pengguna (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('kepsek', 'guru', 'tu', 'ortu', 'admin') NOT NULL,
    status_akun VARCHAR(20) DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tb_kelas (
    id_kelas INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_kelas VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS tb_siswa (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_siswa VARCHAR(100) NOT NULL,
    nama_panggilan VARCHAR(50),
    nis VARCHAR(20) NOT NULL UNIQUE,
    jenis_kelamin ENUM('Laki-laki', 'Perempuan'),
    tempat_lahir VARCHAR(100),
    tanggal_lahir DATE NOT NULL,
    id_kelas INT(11),
    nama_ayah VARCHAR(100),
    strata_ayah VARCHAR(50),
    pekerjaan_ayah VARCHAR(100),
    no_telp_ayah VARCHAR(20),
    nama_ibu VARCHAR(100),
    strata_ibu VARCHAR(50),
    pekerjaan_ibu VARCHAR(100),
    no_telp_ibu VARCHAR(20),
    alamat TEXT,
    status ENUM('Aktif', 'Cuti', 'Lulus', 'Keluar') DEFAULT 'Aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kelas) REFERENCES tb_kelas(id_kelas) ON DELETE SET NULL
);

-- Data Awal Kelas
INSERT IGNORE INTO tb_kelas (nama_kelas) VALUES ('Kelas A1'), ('Kelas A2'), ('Kelas B1'), ('Kelas B2');

