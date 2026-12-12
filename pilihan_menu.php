<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Kedai kopi</title>
    <link rel="stylesheet" href="hiasan.css" />
</head>

<body>
    <header>
        <nav class="atas">
            <h1 style="color: white">Kedai kopi senja</h1>
            <h3 style="color: white">sentuhan hangat senjamu</h3>
            <ul>
                <li><a href="#beranda">beranda</a></li>
                <li><a href="#menu">menu</a></li>
                <li><a href="#contak">kontak</a></li>
            </ul>
        </nav>
        <nav class="bawah">
            <h1 style="color: brown">Pilihan data</h1>
            <h3 style="color: brown">Data apa yang ingin di lihat</h3>
        </nav>
    </header>
    <main>
        <section id="katalog-section">
            <div class="produk-grid">
                <div class="produk-item">
                    <h3>Data Pelanggan</h3>
                    <p class="kategori-tag">Ini adalah isi tabel anggota</p>
                    <a href="data_pelanggan.php" class="btn-beli">Lihat</a>
                </div>
                <div class="produk-item" data-harga="3000">
                    <h3>Amerikano</h3>
                    <p class="kategori-tag">Ekpreso ringan dengan air panas</p>
                    <p class="harga-text">Rp 300.000</p>
                    <button class="btn-beli">Pesan</button>
                </div>
                <div class="produk-item" data-harga="25000">
                    <h3>Capucino</h3>
                    <p class="kategori-tag">Paduan ekpreso dengan susu yang lembut</p>
                    <p class="harga-text">Rp 25.000</p>
                    <button class="btn-beli">Pesan</button>
                </div>              
            </div>
        </section>
    </main>
    <footer>
        <p>Jl wong cilcap no.67 |buka kalo niat aja.</p>
    </footer>
</body>

</html>