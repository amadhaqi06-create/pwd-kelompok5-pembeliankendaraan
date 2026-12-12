<?php
require_once 'koneksi.php';
// require_once 'auth.php'; 

// Nur fahmi hidayat 250102055
// Proses Hapus Data

// Ambil seluruh data dari tabel anggota
$query = "SELECT * FROM pelanggan";
$hasil = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Anggota</title>
    <link rel="stylesheet" href="form.css?v=4">
</head>

<body>
    <header class="navbar">
        <h1>Daftar Pelanggan</h1>
        <nav>
            <ul class="menu">
                <li><a href="#tentang">Tentang</a></li>
                <li><a href="form_anggota.php">Tambah Data</a></li>
                <li><a href="form_anggota.php">Tambah Data</a></li>
                    </form>
                        <form action="logout.php" method="POST">
                        <button type="submit" name="logout" onclick="return confirm('Yakin ingin logout?')">
                            Logout
                        </button>
                    </form>
            </ul>
        </nav>
    </header>
    <main>
        <div class="wadah-tabel">
            <table border="1">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>No Anggota</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>No HP</th>
                        <th>Jenis Anggota</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($baris = mysqli_fetch_assoc($hasil)) : ?>
                        <tr>
                            <td><?= htmlspecialchars($baris['id']); ?></td>
                            <td><?= htmlspecialchars($baris['nik']); ?></td>
                            <td><?= htmlspecialchars($baris['nama_pelanggan']); ?></td>
                            <td><?= htmlspecialchars($baris['email']); ?></td>
                            <td><?= htmlspecialchars($baris['no_hp']); ?></td>
                            <td><?= htmlspecialchars($baris['pekerjaan']); ?></td>
                            <td><?= htmlspecialchars($baris['alamat']); ?></td>
                            <td>
                                <a href="edit.php?id=<?= htmlspecialchars($baris['id']); ?>">Edit</a>
                                <form action="hapus.php" method="POST" onsubmit="return confirm('Yakin ingin hapus data ini?');"
                                style="display:inline;">
                                <input type="hidden" name="id" value="<?= htmlspecialchars($baris['id']); ?>">
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    <!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Kedai Kopi Senja</title>
    <link rel="stylesheet" href="hiasan.css" />
</head>

<body>
    <header id="beranda">
        <nav class="atas">
            <h1>Kedai Kopi Senja</h1>
            <h3>Sentuhan hangat senjamu</h3>
            <ul>
                <li><a href="#beranda">Beranda</a></li>
                <li><a href="#menu">Menu</a></li>
                <li><a href="#kontak">Kontak</a></li>
            </ul>
        </nav>
        <nav class="bawah">
            <h1>Menu Pilihan Kami</h1>
            <h3>Pilih Kategori lalu tambahkan menu favorit</h3>
        </nav>
    </header>

    <main id="menu">
        <!-- 3 Kotak Form Sentuh Vertikal untuk Pindah File -->
        <section class="kategori-navigasi">
            <form action="kopi.html" method="get" class="kotak-kategori" onclick="this.submit()">
                <div class="kategori-kiri">
                    <span class="ikon-kategori">☕</span>
                    <div>
                        <h4>Kategori Kopi</h4>
                        <p>Lihat semua varian espresso & kopi susu</p>
                    </div>
                </div>
                <span class="panah">&rarr;</span>
            </form>

            <form action="non-kopi.html" method="get" class="kotak-kategori" onclick="this.submit()">
                <div class="kategori-kiri">
                    <span class="ikon-kategori">🍵</span>
                    <div>
                        <h4>Non-Kopi & Teh</h4>
                        <p>Minuman segar selain kopi</p>
                    </div>
                </div>
                <span class="panah">&rarr;</span>
            </form>

            <form action="makanan.html" method="get" class="kotak-kategori" onclick="this.submit()">
                <div class="kategori-kiri">
                    <span class="ikon-kategori">🥪</span>
                    <div>
                        <h4>Makanan & Camilan</h4>
                        <p>Teman santai pendamping kopi</p>
                    </div>
                </div>
                <span class="panah">&rarr;</span>
            </form>
        </section>

        <!-- Katalog Produk -->
        <section id="katalog-section">
            <div class="produk-grid">
                <div class="produk-item" data-harga="22000">
                    <h3>Kopi Susu Senja</h3>
                    <p class="kategori-tag">Espresso dengan Susu dan Gula Aren</p>
                    <p class="harga-text">Rp 22.000</p>
                    <button class="btn-beli">Pesan</button>
                </div>
                <div class="produk-item" data-harga="18000">
                    <h3>Americano</h3>
                    <p class="kategori-tag">Espresso ringan dengan air panas</p>
                    <p class="harga-text">Rp 18.000</p>
                    <button class="btn-beli">Pesan</button>
                </div>
                <div class="produk-item" data-harga="25000">
                    <h3>Cappuccino</h3>
                    <p class="kategori-tag">Paduan espresso dengan susu yang lembut</p>
                    <p class="harga-text">Rp 25.000</p>
                    <button class="btn-beli">Pesan</button>
                </div>
                <div class="produk-item" data-harga="15000">
                    <h3>Roti Bakar</h3>
                    <p class="kategori-tag">Roti tebal dengan cokelat dan keju</p>
                    <p class="harga-text">Rp 15.000</p>
                    <button class="btn-beli">Pesan</button>
                </div>
                <div class="produk-item" data-harga="15000">
                    <h3>Kentang Goreng</h3>
                    <p class="kategori-tag">Kentang renyah dengan saus sambal</p>
                    <p class="harga-text">Rp 15.000</p>
                    <button class="btn-beli">Pesan</button>
                </div>
            </div>
        </section>
    </main>

    <footer id="kontak">
        <p>Jl. Wong Cilacap No. 67 | Buka kalau niat aja.</p>
    </footer>
</body>

</html>
/tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>

</html>