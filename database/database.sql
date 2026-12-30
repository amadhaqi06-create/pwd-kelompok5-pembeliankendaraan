CREATE DATABASE pembelian_kendaraan;

USE pembelian_kendaraan;

-- satu tabel untuk admin dan pembeli, dibedakan dikolom role
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(20) NOT NULL,
    username VARCHAR(30) NOT NULL UNIQUE,
    password VARCHAR(20) NOT NULL,
    role ENUM('admin', 'pembeli') NOT NULL DEFAULT 'pembeli' --ini di isi untuk membatasi hak
);

-- Tabel Kendaraan
CREATE TABLE kendaraan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kendaraan VARCHAR(100), NOT NULL
    jenis ENUM('Mobil', 'Motor') NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    foto VARCHAR(255) NOT NULL DEFAULT '' -- nama file fotonya
);

-- Tabel Transaksi
CREATE TABLE transaksi (
    id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    id_user INT NOT NULL,
    total INT NOT NULL,
    FOREIGN KEY (id_user) REFERENCES users(id_user)
);

-- Tabel Detail Transaksi
CREATE TABLE detail_pembelian (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_transaksi INT NOT NULL,
    id_kendaraan INT NOT NULL,
    jumlah INT NOT NULL,
    jumlah INT NOT NULL,
    subtotal INT NOT NULL,
    FOREIGN KEY (id_transaksi) REFERENCES transaksi(id),
    FOREIGN KEY (id_kendaraan) REFERENCES kendaraan (id_kendaraan)
);
