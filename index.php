<?php
require "components/session_protect.php";
requireLogin(); 
require "config/koneksi.php";
require "components/components.php";

// LOGIKA KODE KAMU

$username = $_SESSION['username'];
$stmt = $koneksi->prepare("SELECT username FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$nama = $row ? $row['username'] : "User";


$stmt = $koneksi->prepare("SELECT * FROM roti");
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <?= head("Dashbord");  ?>
</head>

<body>
  <?php navbar() ?>

  <main class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Selamat Datang, <?= $nama ?></h2>
      <a href="tambah.php"><button type="button" class="btn btn-primary shadow-sm">Tambah menu roti</button></a>
    </div>

    <section class="d-flex flex-wrap gap-4 mt-4 justify-content-start">
      <?php while ($data = mysqli_fetch_assoc($result)) :  ?>
        <?php cardMenu($data) ?>
      <?php endwhile; ?>
    </section>
  </main>

  <?php footer() ?>
</body>

</html>