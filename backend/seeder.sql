USE db_kampus;

-- Clear tables before seeding to avoid duplicates (optional but helpful for repeated runs)
SET FOREIGN_KEY_CHECKS = 0;
DELETE FROM `peserta_kelas`;
DELETE FROM `kelas`;
DELETE FROM `mata_kuliah`;
DELETE FROM `mahasiswa`;
DELETE FROM `dosen`;
DELETE FROM `prodi`;
DELETE FROM `jurusan`;
DELETE FROM `users` WHERE `role` != 'admin';

-- Reset Auto Increment so IDs start from 1 again
ALTER TABLE `peserta_kelas` AUTO_INCREMENT = 1;
ALTER TABLE `kelas` AUTO_INCREMENT = 1;
ALTER TABLE `mata_kuliah` AUTO_INCREMENT = 1;
ALTER TABLE `mahasiswa` AUTO_INCREMENT = 1;
ALTER TABLE `dosen` AUTO_INCREMENT = 1;
ALTER TABLE `prodi` AUTO_INCREMENT = 1;
ALTER TABLE `jurusan` AUTO_INCREMENT = 1;
-- Users start from 2 because Admin is usually ID 1
ALTER TABLE `users` AUTO_INCREMENT = 2;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Seed Jurusan
INSERT INTO `jurusan` (`kode_jurusan`, `nama_jurusan`) VALUES 
('JTI', 'Teknologi Informasi'),
('JAK', 'Akuntansi'),
('JAN', 'Administrasi Niaga');

-- 2. Seed Prodi
INSERT INTO `prodi` (`jurusan_id`, `kode_prodi`, `nama_prodi`) VALUES 
(1, 'TI', 'D4 Teknik Informatika'),
(1, 'MI', 'D3 Manajemen Informatika'),
(2, 'AM', 'D4 Akuntansi Manajemen'),
(3, 'AB', 'D4 Administrasi Bisnis');

-- 3. Seed Users for Dosen (password: password)
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES 
('Dr. Ir. Ahmad Subarjo', 'ahmad@dosen.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'dosen'),
('Siti Aminah, S.Kom, M.T.', 'siti@dosen.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'dosen');

-- 4. Seed Dosen
INSERT INTO `dosen` (`user_id`, `kode_dosen`, `nama_dosen`) VALUES 
((SELECT `id` FROM `users` WHERE `email` = 'ahmad@dosen.com'), 'D001', 'Dr. Ir. Ahmad Subarjo'),
((SELECT `id` FROM `users` WHERE `email` = 'siti@dosen.com'), 'D002', 'Siti Aminah, S.Kom, M.T.');

-- 5. Seed Users for Mahasiswa (password: password)
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES 
('Budi Santoso', 'budi@mahasiswa.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'mahasiswa'),
('Ani Wijaya', 'ani@mahasiswa.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'mahasiswa'),
('Rizky Pratama', 'rizky@mahasiswa.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'mahasiswa');

-- 6. Seed Mahasiswa
INSERT INTO `mahasiswa` (`user_id`, `prodi_id`, `nim`, `nama_mahasiswa`) VALUES 
((SELECT `id` FROM `users` WHERE `email` = 'budi@mahasiswa.com'), 1, '2241720001', 'Budi Santoso'),
((SELECT `id` FROM `users` WHERE `email` = 'ani@mahasiswa.com'), 1, '2241720002', 'Ani Wijaya'),
((SELECT `id` FROM `users` WHERE `email` = 'rizky@mahasiswa.com'), 2, '2231720001', 'Rizky Pratama');

-- 7. Seed Mata Kuliah
INSERT INTO `mata_kuliah` (`prodi_id`, `kode_matkul`, `nama_matkul`, `sks`) VALUES 
(1, 'TIW01', 'Pemrograman Web', 4),
(1, 'TID01', 'Basis Data', 3),
(1, 'TIJ01', 'Pemrograman Java', 4),
(2, 'MIW01', 'Web Dasar', 3),
(2, 'MID01', 'Database Fundamental', 2);

-- 8. Seed Kelas (Jadwal Kuliah)
INSERT INTO `kelas` (`matkul_id`, `dosen_id`, `nama_kelas`, `hari`, `jam_mulai`, `jam_selesai`, `ruangan`) VALUES 
(1, 1, 'TI-2A', 'Senin', '08:00:00', '12:00:00', 'R.01'),
(2, 1, 'TI-2A', 'Selasa', '08:00:00', '11:00:00', 'R.05'),
(3, 2, 'TI-2B', 'Rabu', '13:00:00', '17:00:00', 'Lab. Terpadu'),
(4, 2, 'MI-1A', 'Kamis', '08:00:00', '11:00:00', 'R.02');

-- 9. Seed Peserta Kelas (KRS Mahasiswa)
INSERT INTO `peserta_kelas` (`kelas_id`, `mahasiswa_id`) VALUES 
(1, 1), (2, 1),
(1, 2), (2, 2),
(4, 3);
