<?php
// LAKUKAN REQUIRE DULU
require "components/session_protect.php";
requireLogin(); 
require "config/koneksi.php";
require "components/components.php";

// LOGIKA KODE KAMU
$id = $_GET['id_roti'] ?? null;
if (!$id) {
    header("Location: index.php"); // redirect kalau id_roti tidak ada
    exit;
}

$sql = "SELECT * FROM roti  WHERE id_roti='$id'";
$result = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "Data roti tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <?= head("Detail Menu");  ?>
</head>

<body>
  <?php navbar() ?>

  <main class="container my-5">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none" style="color: #4B774B;">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= $data['nama_roti'] ?></li>
      </ol>
    </nav>

    <h1 class="mb-4">Detail Data Roti</h1>

    <div class="card p-4 shadow-lg">
      <div class="d-flex flex-wrap gap-5 align-items-center">
        <img src="<?= $data['gambar_url'] ?>" alt="<?= $data['nama_roti'] ?>" class="rounded detail-image object-cover w-50 h-auto">

        <div>
          <h2 class="display-5 mb-3" style="color: #4B774B;"><?= $data['nama_roti'] ?></h2>

          <div class="mb-3">
            <p class="fs-5 m-0"><span class="fw-bold">Jenis Roti: <?= $data['nama_roti'] ?></span>
            <p class="fs-5 m-0">Harga<span class="fw-bold">Harga: Rp<?= $data['harga'] ?></p>
            <p class="fs-5 m-0"><span class="fw-bold">Status:</span>
            <span class="fw-bold">
              <?= $data['status'] ?>
            </span>
          </p>
        </div>
        <?php if ($data['status'] === 'Tersedia') : ?>
          <form action="logic/status.logic.php" method="post" class="mt-4">
              <input type="hidden" name="id" value="<?= $data['id_roti'] ?>">
              <button type="submit" name="beli" class="btn btn-primary btn-lg shadow">Update Status</button>
            </form>
          <?php endif; ?>

          <div class="mt-4 d-flex gap-2">
            <a href="update.php?id_roti=<?=$data['id_roti']?>" class="btn btn-warning btn-sm">Edit Data</a>
            <a href="logic/delete.logic.php?id_roti=<?=$data['id_roti']?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus Data</a>
          </div>
        </div>
      </div>
    </div>
  </main>
  <?php footer() ?>
</body>

</html>