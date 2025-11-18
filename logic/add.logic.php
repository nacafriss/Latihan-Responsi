<?php
include "../config/koneksi.php";

if (strtoupper($_SERVER["REQUEST_METHOD"]) == "POST") {
    $nama = $_POST["nama"];
    $jenis = $_POST["jenis"];
    $harga = $_POST["harga"];
    $gambar = $_POST["gambar"];
    $status = "Tersedia";

    if (empty($gambar)) {
        $gambar = "https://placehold.co/600x400?text=Foto+Kosong
";
    }
 
    $query = "INSERT INTO roti (nama_roti, jenis_roti, harga, status, gambar_url) VALUES (?, ?, ?, ?, ?)";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("ssiss", $nama, $jenis, $harga, $status, $gambar);
    $hasil =  $stmt->execute();

    if ($hasil) {
        header("Location: ../index.php?");
        exit();
    } else {
        echo "Gagal insert: " . $stmt->error;
    }
}

mysqli_close($koneksi);
?>
