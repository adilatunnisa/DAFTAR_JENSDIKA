<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "dbdaftar";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["nama"]) && isset($_POST["hp"]) && isset($_POST["jurusan"])) {
  $nama    = $conn->real_escape_string($_POST["nama"]);
  $hp      = $conn->real_escape_string($_POST["hp"]);
  $jurusan = $conn->real_escape_string($_POST["jurusan"]);

  if (!empty($nama) && !empty($hp) && !empty($jurusan)) {
    $sql = "INSERT INTO eskul (nama, hp, jurusan) VALUES ('$nama', '$hp', '$jurusan')";
    if ($conn->query($sql) === TRUE) {
      echo "sukses|$nama";
    } else {
      echo "gagal|Terjadi kesalahan menyimpan data.";
    }
  } else {
    echo "gagal|Mohon isi semua field.";
  }
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Gabung JENSDIKA</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="left-section">
    <div class="judul-logo">
      <img src="putra.png" alt="Logo 1">
      <div class="title-horizontal">
        <div class="huruf">J</div><div class="huruf">E</div><div class="huruf">N</div><div class="huruf">S</div>
        <div class="huruf">D</div><div class="huruf">I</div><div class="huruf">K</div><div class="huruf">A</div>
      </div>
      <img src="putri.png" alt="Logo 2">
    </div>
    <div class="subtitle">Ambalan Jenderal Soedirman & Raden Dewi Sartika</div>
    <div class="image-grid">
      <img src="DA.jpg">
      <img src="kompra.jpg">
      <img src="ngaprak.jpg">
      <img src="smanel.jpg">
      <img src="bidik.jpg">
      <img src="kompra2.jpg">
      <img src="musyam.jpg">
      <img src="pengenalan.jpg">
    </div>
  </div>

  <div class="form-container">
    <h2>GABUNG BERSAMA<br>JENSDIKA!!</h2>
    <p>Isi data. Langsung gabung!</p>
    <form id="formDaftar">
      <input type="text" name="nama" id="nama" placeholder="Nama" required>
      <input type="text" name="hp" id="hp" placeholder="No. HP" required>
      <select name="jurusan" id="jurusan" required>
        <option value="" disabled selected>Pilih Jurusan</option>
        <option value="PPLG">PPLG</option>
        <option value="Animasi">Animasi</option>
        <option value="BCF">BCF</option>
        <option value="TO">TO</option>
        <option value="TPFL">TPFL</option>
      </select>
      <button type="submit">Daftar</button>
    </form>
    <div class="form-icons">
      <a href="https://instagram.com" target="_blank"><i class='bx bxl-instagram'></i></a>
      <a href="mailto:adilatunnisa09@gmail.com"><i class='bx bx-envelope'></i></a>
    </div>
  </div>
  <script src="main.js"></script>
</body>
</html>
