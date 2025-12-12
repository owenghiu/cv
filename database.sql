-- Database: cv_web
-- Create database
CREATE DATABASE IF NOT EXISTS cv_web CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE cv_web;

-- Tabel 1: profil
CREATE TABLE IF NOT EXISTS profil (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    deskripsi TEXT,
    foto VARCHAR(255),
    keahlian TEXT
);

-- Tabel 2: pendidikan
CREATE TABLE IF NOT EXISTS pendidikan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tahun_mulai VARCHAR(10),
    tahun_selesai VARCHAR(10),
    institusi VARCHAR(255) NOT NULL,
    jurusan VARCHAR(255),
    deskripsi TEXT
);

-- Tabel 3: pengalaman
CREATE TABLE IF NOT EXISTS pengalaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kegiatan VARCHAR(255) NOT NULL,
    instansi VARCHAR(255),
    tanggal_mulai DATE,
    tanggal_selesai DATE,
    deskripsi TEXT,
    tools TEXT
);

-- Tabel 4: artikel
CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    tanggal DATE,
    penulis VARCHAR(255),
    isi TEXT,
    thumbnail VARCHAR(255)
);

-- Tabel 5: kontak
CREATE TABLE IF NOT EXISTS kontak (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    pesan TEXT,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data for profil
INSERT INTO profil (nama, deskripsi, foto, keahlian) VALUES
('Nama Lengkap Kamu', 'Saya adalah seorang pelajar di jurusan Rekayasa Perangkat Lunak yang antusias belajar teknologi informasi dan pengembangan perangkat lunak. Saya memiliki minat besar dalam membuat aplikasi yang bermanfaat bagi masyarakat.', 'images/profile-placeholder.jpg', 'Web Development, Database, UI/UX, Programming, Soft Skills');

-- Insert sample data for pendidikan
INSERT INTO pendidikan (tahun_mulai, tahun_selesai, institusi, jurusan, deskripsi) VALUES
('2020', '2023', 'SMKN 1 Bawang', 'Rekayasa Perangkat Lunak', 'Melanjutkan pendidikan ke jenjang Sekolah Menengah Kejuruan di jurusan Rekayasa Perangkat Lunak'),
('2023', '2025', 'Politeknik Negeri Example', 'Teknologi Informasi', 'Melanjutkan pendidikan ke jenjang Diploma 3 di jurusan Teknologi Informasi');

-- Insert sample data for pengalaman
INSERT INTO pengalaman (nama_kegiatan, instansi, tanggal_mulai, tanggal_selesai, deskripsi, tools) VALUES
('Praktik Kerja Lapangan', 'PT. Contoh Perusahaan', '2023-01-01', '2023-06-30', 'Melakukan praktik kerja lapangan selama 6 bulan di bagian IT Development', 'PHP, MySQL, HTML, CSS'),
('Project Web Development', 'Sekolah', '2022-09-01', '2022-11-30', 'Mengembangkan sebuah sistem informasi berbasis web untuk keperluan internal sekolah', 'PHP, MySQL, JavaScript'),
('Lomba Pemrograman', 'Universitas Negeri Example', '2022-05-15', '2022-05-15', 'Mengikuti lomba pemrograman tingkat nasional dalam tim 3 orang', 'Python, Java, Problem Solving');

-- Insert sample data for artikel
INSERT INTO artikel (judul, tanggal, penulis, isi, thumbnail) VALUES
('Belajar Web Development dari Nol', '2024-01-15', 'Nama Lengkap Kamu', 'Artikel ini membahas bagaimana memulai belajar pengembangan web dari dasar hingga mahir. Langkah-langkah yang harus diikuti, teknologi yang perlu dipelajari, dan sumber belajar yang bisa digunakan.', 'images/article1.jpg'),
('Tips dan Trik dalam Database MySQL', '2024-02-20', 'Nama Lengkap Kamu', 'Kumpulan tips dan trik dalam menggunakan database MySQL yang bisa membantu meningkatkan performa dan efisiensi dalam pengelolaan data.', 'images/article2.jpg'),
('Membangun CV Digital dengan PHP dan MySQL', '2024-03-10', 'Nama Lengkap Kamu', 'Tutorial tentang bagaimana cara membuat CV digital menggunakan teknologi web seperti PHP dan MySQL, serta manfaatnya dalam dunia kerja digital.', 'images/article3.jpg');