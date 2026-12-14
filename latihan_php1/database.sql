-- Import lewat phpMyAdmin: pilih database webdailyjournal > tab Import
CREATE DATABASE IF NOT EXISTS webdailyjournal;
USE webdailyjournal;

CREATE TABLE IF NOT EXISTS user (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

-- password disimpan dengan md5 (sesuai slide materi 9)
INSERT IGNORE INTO user (username, password) VALUES
('Dewangga', MD5('males')),
('admin', MD5('123'));

CREATE TABLE IF NOT EXISTS article (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul TEXT,
  isi TEXT,
  gambar TEXT,
  tanggal DATETIME,
  username VARCHAR(50)
);

-- data awal, hanya diisi kalau tabel article masih kosong
INSERT INTO article (judul, isi, gambar, tanggal, username)
SELECT * FROM (
  SELECT 'Memulai Pagi', 'Bangun lebih awal, bersiap ke kampus, sarapan, lalu mengecek jadwal kuliah dan daftar tugas hari ini.', 'foto1.jpg', NOW(), 'Dewangga' UNION ALL
  SELECT 'Belajar di Kelas', 'Mengikuti perkuliahan, mencatat materi penting, dan aktif bertanya agar konsep yang dipelajari semakin mudah dipahami.', 'foto2.jpg', NOW(), 'Dewangga' UNION ALL
  SELECT 'Mengerjakan Tugas', 'Meluangkan waktu di perpustakaan atau tempat belajar untuk menyelesaikan tugas dan mengulang materi bersama teman.', 'foto3.jpg', NOW(), 'Dewangga' UNION ALL
  SELECT 'Waktu Bersama Teman', 'Beristirahat sejenak, makan bersama teman, dan berbagi cerita setelah menjalani kegiatan perkuliahan.', 'foto4.jpg', NOW(), 'Dewangga' UNION ALL
  SELECT 'Evaluasi Malam', 'Mengecek kembali tugas yang selesai, menyiapkan perlengkapan kuliah, dan menyusun prioritas untuk esok hari.', 'foto5.jpg', NOW(), 'Dewangga'
) AS awal
WHERE NOT EXISTS (SELECT 1 FROM article);
