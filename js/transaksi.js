// Menghitung subtotal tiap baris dan total semuanya
function hitung() {
  var baris = document.getElementsByClassName("item");
  var total = 0;

  for (var i = 0; i < baris.length; i++) {
    var pilih = baris[i].querySelector("select");
    var harga = Number(pilih.options[pilih.selectedIndex].getAttribute("data-harga"));
    var jumlah = Number(baris[i].querySelector("input").value);
    var subtotal = harga * jumlah;

    baris[i].querySelector(".subtotal").innerHTML = "Rp " + subtotal.toLocaleString("id-ID");
    total = total + subtotal;
  }
  document.getElementById("total").innerHTML = "Rp " + total.toLocaleString("id-ID");
}

// Menambah baris item dengan menyalin baris pertama
function tambahItem() {
  var baru = document.getElementsByClassName("item")[0].cloneNode(true);
  baru.querySelector("select").value = "";
  baru.querySelector("input").value = 1;
  document.getElementById("daftar-item").appendChild(baru);
  hitung();
}

// Validasi sebelum disimpan
function cekTransaksi() {
  var pesan = "";
  var baris = document.getElementsByClassName("item");

  for (var i = 0; i < baris.length; i++) {
    if (baris[i].querySelector("select").value == "") pesan = "Semua item harus dipilih";
    if (baris[i].querySelector("input").value <= 0) pesan = "Jumlah tidak boleh nol";
  }

  document.getElementById("pesan").innerHTML = pesan;
  return pesan == "";
}

hitung(); 
