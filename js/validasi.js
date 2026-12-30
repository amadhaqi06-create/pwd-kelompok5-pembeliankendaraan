// Validasi form login: isian tidak boleh kosong
function cekLogin() {
  var username = document.getElementById("username").value;
  var password = document.getElementById("password").value;

  if (username.trim() == "" || password == "") {
    document.getElementById("pesan").innerHTML = "Username dan password wajib diisi";
    return false; // form tidak dikirim
  }
  return true;
}

// Validasi form kendaraan
function cekKendaraan() {
  var nama = document.getElementById("nama").value;
  var harga = document.getElementById("harga").value;
  var stok = document.getElementById("stok").value;

  if (nama.trim() == "" || harga <= 0 || stok == "" || stok < 0) {
    document.getElementById("pesan").innerHTML = "Lengkapi data. Harga harus lebih dari 0, stok tidak boleh minus";
    return false;
  }
  return true;
}

// Validasi form registrasi
function cekDaftar() {
  var nama = document.getElementById("nama").value;
  var username = document.getElementById("username").value;
  var password = document.getElementById("password").value;
  if (nama.trim() == "" || username.trim() == "" || password.length < 6) {
    document.getElementById("pesan").innerHTML = "Lengkapi data, password minimal 6 karakter";
    return false;
  }
  return true;
}
