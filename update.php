<?php
// LAKUKAN REQUIRE DULU
require "components/session_protect.php";
requireLogin(); 
require "config/koneksi.php";
require "components/components.php";

// LOGIKA KODE KAMU
if (!isset($_GET['id_roti'])) {
  die("Error: ID tidak ditemukan di URL!");
}

$id = $_GET['id_roti'];
$sql = "SELECT * FROM roti WHERE id_roti='$id'";
$result = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <?= head("Update Data");  ?>
</head>

<body>
  <?php navbar() ?>

  <main class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Update Data Roti: <span class="fw-bold"><?= $data['nama_roti'] ?></span></h2>
    </div>

    <div class="card p-4 shadow-sm">
      <form action="logic/update.logic.php" method="post">
        <input type="hidden" name="id" value="<?= $data['id_roti'] ?>">
        <div class="mb-3">
          <label for="nama" class="form-label fw-bold">Nama Roti</label>
          <input name="nama" type="text" class="form-control" id="nama" placeholder="Nama Roti" value="<?= $data['nama_roti'] ?>" required>
        </div>
        <div class="mb-3">
          <label for="jenis" class="form-label fw-bold">Jenis Roti</label>
          <select name="jenis" id="jenis" class="form-select" aria-label="Default select example" required>
            <option disabled><?= $data['jenis_roti'] ?></option>
            <option value="Roti Manis">Roti Manis</option>
            <option value="Roti Tawar">Roti Tawar</option>
            <option value="Roti Sobek">Roti Sobek</option>
          </select>
        </div>
        <div class="mb-3">
          <label for="harga" class="form-label fw-bold">Harga Roti</label>
          <input name="harga" type="number" class="form-control" id="harga" placeholder="<?= $data['harga'] ?>" min="0" value="<?=$data['harga']?>"required>
        </div>
        <div class="mb-3">
          <label for="status" class="form-label fw-bold">Status</label>
          <div class="d-flex gap-3">
            <input id="tersedia" type="radio" name="status" value="Tersedia"
              <?= ($data['status'] == 'Tersedia') ? 'checked' : '' ?>>
            <label for="tersedia">Tersedia</label>

            <input id="habis" type="radio" name="status" value="Habis"
              <?= ($data['status'] == 'Habis') ? 'checked' : '' ?>>
            <label for="habis">Habis</label>
          </div>
        </div>
        <div class="mb-4">
          <label for="gambar" class="form-label fw-bold">Gambar (Link URL)</label>
          <input name="gambar" type="text" class="form-control" id="gambar" placeholder="Link gambar (Unsplash disarankan)" value="<?= $data['gambar_url'] ?>">
        </div>
        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-primary w-100 shadow-sm">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </main>

  <?php footer() ?>
</body>

</html>