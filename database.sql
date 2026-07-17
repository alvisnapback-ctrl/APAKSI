-- Membuat database
CREATE DATABASE IF NOT EXISTS db_peternakan_singaparna;
USE db_peternakan_singaparna;

-- 1. Tabel users (Untuk Semua Pengguna)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL, -- Menggunakan MD5
    nama_lengkap VARCHAR(100) NOT NULL,
    no_hp VARCHAR(15),
    level ENUM('admin', 'pimpinan', 'peternak', 'rumah_makan', 'kurir') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Tabel peternak (Data Khusus Peternak)
CREATE TABLE IF NOT EXISTS peternak (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    alamat TEXT,
    luas_kandang VARCHAR(50),
    tanggal_bergabung DATE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 3. Tabel rumah_makan (Data Khusus Pelanggan)
CREATE TABLE IF NOT EXISTS rumah_makan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    alamat_lengkap TEXT,
    kontak_person VARCHAR(100),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 4. Tabel kategori_produk (Jenis Ayam)
CREATE TABLE IF NOT EXISTS kategori_produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(50) NOT NULL, -- misal: Ayam Ukuran 1kg, Ayam Besar
    harga_per_ekor DECIMAL(10,2) NOT NULL
);

-- 5. Tabel setoran_panen (Peternak Setor ke Asosiasi)
CREATE TABLE IF NOT EXISTS setoran_panen (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_peternak INT NOT NULL,
    kategori_id INT NOT NULL,
    tanggal_setor DATE NOT NULL,
    jumlah_ekor INT NOT NULL,
    total_berat DECIMAL(8,2), -- opsional, dlm kg
    status ENUM('pending', 'diterima') DEFAULT 'pending',
    keterangan TEXT,
    FOREIGN KEY (id_peternak) REFERENCES peternak(id) ON DELETE CASCADE,
    FOREIGN KEY (kategori_id) REFERENCES kategori_produk(id) ON DELETE RESTRICT
);

-- 6. Tabel stok_ayam (Stok Milik Asosiasi)
CREATE TABLE IF NOT EXISTS stok_ayam (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kategori_id INT NOT NULL UNIQUE,
    jumlah_stok INT DEFAULT 0,
    tanggal_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori_produk(id) ON DELETE CASCADE
);

-- 7. Tabel pesanan (Dari Rumah Makan)
CREATE TABLE IF NOT EXISTS pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_rumah_makan INT NOT NULL,
    tanggal_pesan DATETIME DEFAULT CURRENT_TIMESTAMP,
    tanggal_kirim DATE NOT NULL,
    status_pesanan ENUM('pesan', 'diproses', 'dikirim', 'selesai') DEFAULT 'pesan',
    total_harga DECIMAL(12,2) NOT NULL,
    catatan TEXT,
    FOREIGN KEY (id_rumah_makan) REFERENCES rumah_makan(id) ON DELETE CASCADE
);

-- 8. Tabel detail_pesanan (Isi dari Pesanan)
CREATE TABLE IF NOT EXISTS detail_pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_pesanan INT NOT NULL,
    kategori_id INT NOT NULL,
    jumlah_ekor INT NOT NULL,
    harga_saat_ini DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_pesanan) REFERENCES pesanan(id) ON DELETE CASCADE,
    FOREIGN KEY (kategori_id) REFERENCES kategori_produk(id) ON DELETE RESTRICT
);

-- 9. Tabel pengiriman (Untuk Kurir)
CREATE TABLE IF NOT EXISTS pengiriman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_pesanan INT NOT NULL,
    id_kurir INT NOT NULL,
    status_pengiriman ENUM('dijemput', 'diperjalanan', 'sampai') DEFAULT 'dijemput',
    foto_bukti VARCHAR(255),
    waktu_diperbarui TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pesanan) REFERENCES pesanan(id) ON DELETE CASCADE,
    FOREIGN KEY (id_kurir) REFERENCES users(id) ON DELETE CASCADE
);

-- Hapus data lama agar menghindari duplikat (opsional)
DELETE FROM users;
ALTER TABLE users AUTO_INCREMENT = 1;

-- Insert dummy data admin & pimpinan
INSERT INTO users (id, username, password, nama_lengkap, no_hp, level) VALUES
(1, 'admin', MD5('admin123'), 'Administrator', '081234567890', 'admin'),
(2, 'pimpinan', MD5('pimpinan123'), 'Bapak Pimpinan', '081298765432', 'pimpinan'),
(3, 'peternak1', MD5('peternak123'), 'Asep Peternak', '081211112222', 'peternak'),
(4, 'rumahmakan1', MD5('rm123'), 'RM Sederhana', '081233334444', 'rumah_makan'),
(5, 'kurir1', MD5('kurir123'), 'Ujang Kurir', '081255556666', 'kurir');

-- Insert dummy data profil peternak
INSERT INTO peternak (user_id, alamat, luas_kandang, tanggal_bergabung) VALUES
(3, 'Jl. Peternakan No. 1, Singaparna', '200 m2', '2023-01-15');

-- Insert dummy data profil rumah makan
INSERT INTO rumah_makan (user_id, alamat_lengkap, kontak_person) VALUES
(4, 'Jl. Raya Timur No. 45, Tasikmalaya', 'Bapak Budi');

-- Insert dummy data kategori produk
INSERT INTO kategori_produk (nama_kategori, harga_per_ekor) VALUES
('Ayam Ukuran Kecil (0.8 - 0.9 kg)', 40000),
('Ayam Ukuran Sedang (1.0 - 1.2 kg)', 50000),
('Ayam Ukuran Besar (> 1.2 kg)', 65000);

-- Insert inisial stok
INSERT INTO stok_ayam (kategori_id, jumlah_stok) VALUES
(1, 0),
(2, 0),
(3, 0);
