<?php
session_start();
include "../config/koneksi.php";

// Kode Lainnya
$status = "";

// REGISTER
// Logika Register disini
if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $repass   = $_POST['repassword'];

    if ($password !== $repass) {
        $status = "gagal_password";
    } else {
        $stmt = $koneksi->prepare("SELECT * FROM users WHERE username= ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $status = "duplikat";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $insert = mysqli_query($koneksi, "INSERT INTO users(username,password) VALUES('$username','$hash')");
            if ($insert) {
                $status = "berhasil";
            } else {
                $status = "gagal";
            }
        }
    }
    header("Location: ../register.php?status=$status");
    exit;
}


// LOGIN
// Logika Login disini
if (isset($_POST['login'])) {

    if (empty($_POST['username']) || empty($_POST['password'])) {
        header("Location: ../login.php?status=form_kosong");
        exit;
    }

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $koneksi->prepare("SELECT * FROM users WHERE username = ?");
    if (!$stmt) {
        die("QUERY ERROR: " . $koneksi->error);
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        header("Location: ../login.php?status=username_tidak_ditemukan");
        exit;
    }

    $data = $result->fetch_assoc();

    if (!password_verify($password, $data['password'])) {
        header("Location: ../login.php?status=password_salah");
        exit;
    }

    $_SESSION['username'] = $data['username'];

    header("Location: ../index.php");
    exit;
}

// LOGOUT
// Logika Logout disini
if (isset($_POST['logout'])) {
    session_destroy();
    header('location:../login.php');
}

mysqli_close($koneksi);
