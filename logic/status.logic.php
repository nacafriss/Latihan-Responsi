<?php
include "../config/koneksi.php";

// LOGIKA KAMU
require "../config/koneksi.php";

$id = $_POST['id']??null;

$stmt = $koneksi->prepare("UPDATE roti SET status = 'Habis' WHERE id_roti = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: ../detail.php?id_roti=" . $id);
exit;

mysqli_close($koneksi);
?>
