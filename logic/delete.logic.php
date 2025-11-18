<?php
include "../config/koneksi.php";

// LOGIKA KAMU
$id = $_GET['id_roti'];

$sql = "DELETE FROM roti WHERE id_roti='$id'";
$result = mysqli_query($koneksi, $sql);
if($result){
    header("location:../index.php");
}else{
    echo "Error: Gagal Hapus";
    die();
}

mysqli_close($koneksi);
