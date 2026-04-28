CREATE DATABASE IF NOT EXISTS db_kampus;
USE db_kampus;

SET FOREIGN_KEY_CHECKS = 0;

-- 1. Users Table
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'dosen', 'mahasiswa') NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Jurusan Table
CREATE TABLE IF NOT EXISTS `jurusan` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `kode_jurusan` VARCHAR(20) NOT NULL UNIQUE,
    `nama_jurusan` VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Prodi Table
CREATE TABLE IF NOT EXISTS `prodi` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `jurusan_id` INT NOT NULL,
    `kode_prodi` VARCHAR(20) NOT NULL UNIQUE,
    `nama_prodi` VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`jurusan_id`) REFERENCES `jurusan`(`id`) ON DELETE CASCADE
);

-- 4. Dosen Table
CREATE TABLE IF NOT EXISTS `dosen` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `kode_dosen` VARCHAR(20) NOT NULL UNIQUE,
    `nama_dosen` VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- 5. Mahasiswa Table
CREATE TABLE IF NOT EXISTS `mahasiswa` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `prodi_id` INT NOT NULL,
    `nim` VARCHAR(20) NOT NULL UNIQUE,
    `nama_mahasiswa` VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`prodi_id`) REFERENCES `prodi`(`id`) ON DELETE CASCADE
);

-- 6. Mata Kuliah Table
CREATE TABLE IF NOT EXISTS `mata_kuliah` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `prodi_id` INT NOT NULL,
    `kode_matkul` VARCHAR(20) NOT NULL UNIQUE,
    `nama_matkul` VARCHAR(100) NOT NULL,
    `sks` INT NOT NULL DEFAULT 2,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`prodi_id`) REFERENCES `prodi`(`id`) ON DELETE CASCADE
);

-- 7. Kelas Table (Penjadwalan)
CREATE TABLE IF NOT EXISTS `kelas` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `matkul_id` INT NOT NULL,
    `dosen_id` INT NOT NULL,
    `nama_kelas` VARCHAR(50) NOT NULL,
    `hari` VARCHAR(20) NOT NULL,
    `jam_mulai` TIME NOT NULL,
    `jam_selesai` TIME NOT NULL,
    `ruangan` VARCHAR(50) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`matkul_id`) REFERENCES `mata_kuliah`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`dosen_id`) REFERENCES `dosen`(`id`) ON DELETE CASCADE
);

-- 8. Peserta Kelas Table (KRS)
CREATE TABLE IF NOT EXISTS `peserta_kelas` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `kelas_id` INT NOT NULL,
    `mahasiswa_id` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`kelas_id`) REFERENCES `kelas`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa`(`id`) ON DELETE CASCADE
);

SET FOREIGN_KEY_CHECKS = 1;

-- Seed Admin User (password: admin123)
-- Menggunakan INSERT IGNORE agar tidak error jika dijalankan ulang
INSERT IGNORE INTO `users` (`name`, `email`, `password`, `role`) VALUES 
('Administrator', 'admin@siakad.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
