<?php
include "../config/koneksi.php";

// LOGIKA KAMU
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $jenis = $_POST['jenis'];
    $harga = $_POST['harga'];
    $status = $_POST['status'];
    $gambar = $_POST['gambar'];

    $sql = "UPDATE roti 
            SET nama_roti='$nama',
                jenis_roti='$jenis',
                harga='$harga',
                status='$status',
                gambar_url='$gambar'
            WHERE id_roti='$id'";

    $result = mysqli_query($koneksi, $sql);

    if ($result) {
        header("Location: ../index.php?status=updated");
        exit;
    } else {
        echo "Error : " . mysqli_error($koneksi);
    }
}


mysqli_close($koneksi);
