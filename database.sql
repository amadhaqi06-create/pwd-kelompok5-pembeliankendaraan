CREATE DATABASE pembelian_kendaraan;

USE pembelian_kendaraan;

-- tabel untuk admin
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30),
    password VARCHAR(20),
    nama VARCHAR(20),
    role VARCHAR(100) --ini di isi untuk membatasi hak
)

-- Tabel User untuk Login
CREATE TABLE user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255),
    nama_lengkap VARCHAR(100),
);

-- Tabel Kendaraan
CREATE TABLE kendaraan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kendaraan VARCHAR(100),
    merk VARCHAR(50),
    tahun INT,
    harga INT,
    stok INT
);

-- Tabel Pelanggan
CREATE TABLE pelanggan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nik VARCHAR(20),
    email VARCHAR(100),
    nama_pelanggan VARCHAR(100),
    no_hp VARCHAR(15),
    pekerjaan VARCHAR(50),
    alamat TEXT
);

-- Tabel Pembelian
CREATE TABLE pembelian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_pelanggan INT,
    tanggal DATE,
    total_harga INT,
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id)
);

-- Tabel Detail Pembelian
CREATE TABLE detail_pembelian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_pembelian INT,
    id_kendaraan INT,
    jumlah INT,
    harga INT,
    subtotal INT,
    FOREIGN KEY (id_pembelian) REFERENCES pembelian(id),
    FOREIGN KEY (id_kendaraan) REFERENCES kendaraan(id)
);
