-- Praktikum 10 - PHP OOP dan Framework Modular
CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE latihan_oop;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'draft',
    tag VARCHAR(100) NOT NULL DEFAULT '',
    isi TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (nama, email) VALUES
    ('Davarel Radivan Anwar', 'davarel.312510384@mhs.pelitabangsa.ac.id'),
    ('Budi Santoso', 'budi@example.com');

INSERT INTO artikel (judul, kategori, status, tag, isi) VALUES
    ('Mengenal OOP di PHP', 'Teknologi', 'publish', 'php,oop', 'Class adalah cetak biru, object adalah instance dari class tersebut.'),
    ('Routing dengan Front Controller', 'Pendidikan', 'draft', 'php,web', 'Semua request masuk lewat index.php lalu diarahkan ke modul yang tepat.');
