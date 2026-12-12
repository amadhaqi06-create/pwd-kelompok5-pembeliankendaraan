<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Kedai kopi</title>
    <link rel="stylesheet" href="hiasan/pilihan_menu.css" />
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
                <form action="daftar_pelanggan.php" method="get" class="produk-item" onclick="this.submit()" style="cursor: pointer;">
                    <h3>Data Pelanggan</h3>
                    <p class="kategori-tag">Ini adalah isi tabel anggota</p>
                    <button type="submit" class="btn-beli">Lihat</button>
                </form>
                        
            </div>
        </section>
    </main>
    <footer>
        <p>Jl wong cilcap no.67 |buka kalo niat aja.</p>
    </footer>
</body>

</html>