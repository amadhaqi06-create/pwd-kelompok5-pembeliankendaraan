function hitung() {
    var kendaraan = document.getElementById("kendaraan");
    var jumlah = document.getElementById("jumlah");
    var total = document.getElementById("total");

    var harga = kendaraan.options[kendaraan.selectedIndex].getAttribute("data-harga");
    var banyak = jumlah.value;

    if (harga == null || harga == "0" || banyak < 1) {
        total.innerHTML = "Rp 0";
    } else {
        var hasil = Number(harga) * Number(banyak);
        total.innerHTML = "Rp " + hasil.toLocaleString("id-ID");
    }
}

hitung();
